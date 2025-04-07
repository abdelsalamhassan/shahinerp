<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\SCS\Entities\JobDesignFile;
use Modules\SCS\Entities\Material;
use Modules\SCS\Entities\ScsCategoryMaterial;
use Modules\SCS\Entities\ScsJob;
use Mpdf\Mpdf as Mpdf;
use Yajra\DataTables\Facades\DataTables;

class ScsJobController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            abort(403);
        }
        $pageTitle = "Jobs";
        $lang = app()->getLocale();

        $jobs = ScsJob::with('addedBy')->select('scs_jobs.*');

        if (request()->ajax()) {
            return DataTables::of($jobs)
                ->addColumn('status', function ($job) {
                    return $job->is_closed ? 'Closed' : 'Open';
                })
                ->addColumn('has_crane', function ($job) {
                    return $job->has_crane ? 'Yes' : 'No';
                })
                ->addColumn('has_mezzanine', function ($job) {
                    return $job->has_mezzanine ? 'Yes' : 'No';
                })
                ->addColumn('notes', function ($job) {
                    return $job->notes ?? '';
                })
                ->addColumn('added_by', function ($job) {
                    return $job->addedBy->name ?? 'N/A';
                })
                ->addColumn('tbl_options', function ($job) {
                    $buttons = '
                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_job_btn" data-id="' . $job->id . '">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <a href="' . route('scsJob.show', $job->id) . '" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                        <i class="fa fa-folder"></i>
                    </a>
                    <a href="' . route('scsJob.exportPdf', $job->id) . '" class="btn btn-info btn-icon-anim btn-square btn-xsm" title="Download PDF">
                        <i class="fa fa-file-pdf-o"></i>
                    </a>
                ';
                    if (!$job->is_closed) {
                        $buttons .= '
                        <button class="btn btn-warning btn-icon-anim btn-square btn-xsm closeJob" data-id="' . $job->id . '">
                            <i class="fa fa-lock"></i>
                        </button>
                    ';
                    }
                    return $buttons;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('scs::jobs.index', compact('pageTitle', 'lang'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_number'     => 'required|unique:scs_jobs,job_number',
            'inquiry_number' => 'required',
            'client_name'    => 'required',
            'project_name'   => 'required',
            'building_type'  => 'required',
            'building_length'=> 'required|numeric',
            'building_width' => 'required|numeric',
            'revision_number'=> 'required|integer',
            'notes'          => 'nullable|string',
        ]);

        $job = new ScsJob();
        $job->job_number      = $request->job_number;
        $job->inquiry_number  = $request->inquiry_number;
        $job->client_name     = $request->client_name;
        $job->project_name    = $request->project_name;
        $job->building_type   = $request->building_type;
        $job->building_length = $request->building_length;
        $job->building_width  = $request->building_width;
        $job->revision_number = $request->revision_number;
        $job->notes           = $request->notes;
        $job->has_crane       = $request->has('has_crane') ? 1 : 0;
        $job->has_mezzanine   = $request->has('has_mezzanine') ? 1 : 0;
        $job->added_by        = Auth::id();
        $job->save();

        return response()->json([
            'success' => true,
            'message' => 'Job created successfully',
            'redirect_url' => route('scsJob.show', $job->id)
        ]);
    }

    public function show(ScsJob $job)
    {
        $pageTitle = "Job Materials";
        $categories = ScsCategoryMaterial::all();
        $job->load('materials.category', 'designFiles');
        $totalMaterialsCost = $job->materials->sum('pivot.total_cost');

        return view('scs::jobs.show', compact('job', 'categories', 'pageTitle', 'totalMaterialsCost'));
    }

    public function getMaterialsByCategory($categoryId)
    {
        $materials = Material::where('category_id', $categoryId)->get();
        return response()->json($materials);
    }

    public function storeMaterials(Request $request, ScsJob $job)
    {
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot add materials to a closed job.'], 403);
        }

        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $material = Material::findOrFail($request->material_id);
        $quantity = $request->quantity;

        $total_weight = $quantity * $material->unit_weight;
        $total_cost = $quantity * $material->unit_book_price;

        if ($job->materials()->where('material_id', $material->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Material already added to this job.'], 400);
        }

        $job->materials()->attach($material->id, [
            'quantity' => $quantity,
            'total_weight' => $total_weight,
            'unit_book_price' => $material->unit_book_price,
            'total_cost' => $total_cost,
            'added_by' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Material added successfully']);
    }

    public function destroyMaterial(ScsJob $job, Material $material)
    {
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot delete materials from a closed job.'], 403);
        }

        if (!$job->materials()->where('material_id', $material->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Material not found in this job.'], 404);
        }

        $job->materials()->detach($material->id);

        return response()->json(['success' => true, 'message' => 'Material deleted successfully']);
    }

    public function edit(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403);
        }
        return response()->json($job);
    }

    public function update(Request $request, ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Update')) {
            abort(403);
        }
        $request->validate([
            'job_number'     => 'required|unique:scs_jobs,job_number,' . $job->id,
            'inquiry_number' => 'required',
            'client_name'    => 'required',
            'project_name'   => 'required',
            'building_type'  => 'required',
            'building_length'=> 'required|numeric',
            'building_width' => 'required|numeric',
            'revision_number'=> 'required|integer',
            'total_cost'     => 'sometimes|nullable|numeric',
            'notes'          => 'nullable|string',
        ]);

        $job->job_number      = $request->job_number;
        $job->inquiry_number  = $request->inquiry_number;
        $job->client_name     = $request->client_name;
        $job->project_name    = $request->project_name;
        $job->building_type   = $request->building_type;
        $job->building_length = $request->building_length;
        $job->building_width  = $request->building_width;
        $job->revision_number = $request->revision_number;
        $job->notes           = $request->notes;
        $job->has_crane       = $request->has('has_crane') ? 1 : 0;
        $job->has_mezzanine   = $request->has('has_mezzanine') ? 1 : 0;
        if ($request->filled('total_cost')) {
            $job->total_cost = $request->total_cost;
        }

        $job->updated_by = Auth::id();
        $job->save();

        return response()->json(['success' => true, 'message' => 'Job updated successfully']);
    }

    public function destroy(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Delete')) {
            abort(403);
        }
        $job->delete();
        return response()->json(['success' => true, 'message' => 'Job deleted successfully']);
    }

    public function close(ScsJob $job)
    {
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Job is already closed']);
        }
        $job->is_closed = true;
        $job->closed_at = now();
        $job->closed_by = Auth::id();
        $job->save();

        return response()->json(['success' => true, 'message' => 'Job closed successfully']);
    }

    public function uploadDesignFile(Request $request, ScsJob $job)
    {
        // Check permissions
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403, 'Unauthorized action.');
        }

        // Check if job is closed
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot upload files to a closed job.'], 403);
        }

        // Validate the request
        $request->validate([
            'design_file' => 'required|file|mimes:pdf,zip,txt|max:2048', // 2MB max
            'file_type' => 'required|in:MBS,Staad,Sap',
        ]);

        // Handle the file upload
        $file = $request->file('design_file');
        $filePath = $file->store('design_files', 'public');

        // Save the design file with the original file name
        $designFile = new JobDesignFile([
            'job_id' => $job->id,
            'file_path' => $filePath,
            'file_type' => $request->file_type,
            'original_file_name' => $file->getClientOriginalName(), // Add original file name
            'added_by' => Auth::id(),
        ]);
        $designFile->save();

        return response()->json(['success' => true, 'message' => 'Design file uploaded successfully']);
    }

    public function exportPdf(ScsJob $job)
    {
        // Check user permissions
        if (!Auth::user()->hasPermission('Jobs', 'Read')) {
            abort(403, 'Unauthorized action.');
        }

        // Check if an archived PDF exists
        if ($job->pdf_path && Storage::exists($job->pdf_path)) {
            // Download the existing PDF
            return Storage::download($job->pdf_path, 'Job_' . $job->job_number . '_Report.pdf');
        }

        // If no PDF exists, generate a new one
        $job->load('materials.category');
        $totalMaterialsCost = $job->materials->sum(function ($material) {
            return $material->pivot->quantity * $material->unit_book_price;
        });

        // Initialize mPDF
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'default_font' => 'Arial',
        ]);

        // Generate the PDF content
        $html = view('scs::jobs.pdf', compact('job', 'totalMaterialsCost'))->render();
        $mpdf->WriteHTML($html);

        // Save the PDF to storage
        $fileName = 'Job_' . $job->job_number . '_Report_' . time() . '.pdf';
        $filePath = 'public/pdf_reports/' . $fileName;
        Storage::put($filePath, $mpdf->Output('', 'S'));

        // Store the file path in the database
        $job->pdf_path = $filePath;
        $job->save();

        // Download the newly generated PDF
        return Storage::download($filePath, 'Job_' . $job->job_number . '_Report.pdf');
    }

//    will update in the future to Regenerate PDF If need New updated Or Price
//    public function deletePdf(ScsJob $job)
//    {
//        if ($job->pdf_path && Storage::exists($job->pdf_path)) {
//            Storage::delete($job->pdf_path);
//            $job->pdf_path = null;
//            $job->save();
//        }
//        return redirect()->back()->with('success', 'PDF deleted successfully. A new PDF will be generated on the next export.');
//    }

    public function exportEstimate(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Read')) {
            abort(403, 'Unauthorized action.');
        }

        $job->load('materials.category');
        $materials = $job->materials;

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'default_font' => 'Arial',
        ]);

        $html = view('scs::jobs.estimate_pdf', compact('job', 'materials'))->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('Estimate_' . $job->job_number . '.pdf', 'D');
    }

    public function exportQuoteFact(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Read')) {
            abort(403, 'Unauthorized action.');
        }

        // Load the materials with their category and parent_category
        $job->load('materials.category');

        // Calculate the total steel weight (sum of all materials)
        $totalSteelWeight = $job->materials->sum('pivot.total_weight');

        // Group materials by parent_category and calculate total weight and cost for each group
        $materialsByParentCategory = $job->materials
            ->groupBy('category.parent_category')
            ->map(function ($materials, $parentCategory) {
                return [
                    'parent_category' => $parentCategory,
                    'total_weight' => $materials->sum('pivot.total_weight'),
                    'total_cost' => $materials->sum('pivot.total_cost'), // Add total cost calculation
                    'materials' => $materials->map(function ($material) {
                        return [
                            'name' => $material->name,
                            'category_name' => $material->category->name,
                            'total_weight' => $material->pivot->total_weight,
                            'total_cost' => $material->pivot->total_cost, // Include total cost for each material
                        ];
                    })->sortBy('category_name')->values(),
                ];
            })
            ->sortBy('parent_category')
            ->values();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 20,
            'margin_bottom' => 20,
            'default_font' => 'Arial',
        ]);

        $html = view('scs::jobs.quote_fact_pdf', compact('job', 'totalSteelWeight', 'materialsByParentCategory'))->render();
        $mpdf->WriteHTML($html);

        return $mpdf->Output('QuoteFact_' . $job->job_number . '.pdf', 'D');
    }
}
