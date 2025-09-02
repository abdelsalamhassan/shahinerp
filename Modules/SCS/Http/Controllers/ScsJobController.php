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
use Modules\SCS\Entities\ScsSwpPacking;
use Modules\Strumis\Entities\Contract;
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

        $contracts = Contract::with(['customer'])->latest()->get();
        $jobs = ScsJob::with('addedBy', 'contract.enquiry', 'contract.customer')->select('scs_jobs.*');

        if (request()->ajax()) {
            return DataTables::of($jobs)
                ->addColumn('project_name', function ($job) {
                    return $job->contract->Name ?? 'N/A';
                })
                ->addColumn('inquiry_number', function ($job) {
                    return $job->contract->enquiry->Name ?? 'N/A';
                })
                ->addColumn('customer_name', function ($job) {
                    return $job->contract->customer->Name ?? 'N/A';
                })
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
                        </button>';
                        $buttons .=
                            '   <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_job_btn" data-id="' . $job->id . '">
                                    <i class="fa fa-pencil"></i>
                                </button>
                            ';
                        $buttons .=
                            ' <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteJob" data-id="' . $job->id . '">
                                <i class="fa fa-trash"></i>
                              </button>
                            ';
                        if ($job->form_type === 'quotation') {
                            $buttons .= '
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm convertToJob" data-id="' . $job->id . '">
                                <i class="fa fa-exchange"></i>
                            </button>';
                        }
                    }
                    return $buttons;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('scs::jobs.index', compact('pageTitle', 'contracts', 'lang'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Create')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: You do not have permission to create jobs.'
            ], 403);
        }

        $request->validate([
            'project_id' => ['required', 'exists:Contract,ContractID'],
            'form_type' => ['required', 'in:job,quotation'],
            'building_type' => 'required',
            'building_length' => 'required|numeric',
            'building_width' => 'required|numeric',
            'revision_number' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $target = ScsJob::withTrashed()->where('project_id', $request->project_id)->first();
        if ($target) {
            return response()->json([
                'success' => false,
                'message' => $target->trashed() ? __('The job was previously deleted.') : __('A job with this project ID already exists.')
            ], 422);
        }

        $job = new ScsJob();
        $job->project_id = $request->project_id;
        $job->form_type = $request->form_type;
        $job->building_type = $request->building_type;
        $job->building_length = $request->building_length;
        $job->building_width = $request->building_width;
        $job->revision_number = $request->revision_number;
        $job->notes = $request->notes;
        $job->has_crane = $request->has('has_crane') ? 1 : 0;
        $job->has_mezzanine = $request->has('has_mezzanine') ? 1 : 0;
        $job->added_by = Auth::id();
        $job->save();

        return response()->json([
            'success' => true,
            'message' => ($request->form_type === 'quotation' ? 'Quotation' : 'Job') . ' created successfully.',
            'redirect_url' => route('scsJob.show', $job->id)
        ], 200);
    }

    public function show(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            abort(403);
        }
        $pageTitle = ($job->form_type === 'quotation' ? 'Quotation' : 'Job') . " Materials";
        $categories = ScsCategoryMaterial::all();
        $packings = ScsSwpPacking::with(['topLayer','bottomLayer','swpType','swpThk'])->get();
        $job->load('materials.category', 'packings', 'designFiles', 'contract');
        $totalPackingsCost = 0;

        foreach ($packings as $packing) {
            $packingCost = 0;
            $packingCost +=
                (float)($packing->topLayer->unit_book_price ?? 0)
                +(float)($packing->bottomLayer->unit_book_price ?? 0)
                +(float)($packing->swpType->unit_book_price ?? 0)
                + (float)($packing->swpThk->unit_book_price ?? 0);
            $totalPackingsCost += $packingCost;
        }

        $totalMaterialsCost = $job->materials->sum('pivot.total_cost') + $totalPackingsCost;




        return view('scs::jobs.show', compact('job', 'categories', 'pageTitle', 'totalMaterialsCost', 'totalPackingsCost', 'packings'));
    }

    public function getMaterialsByCategory($categoryId)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            abort(403);
        }
        $materials = Material::where('category_id', $categoryId)->get();
        return response()->json($materials);
    }

    public function storeMaterials(Request $request, ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Create')) {
            abort(403);
        }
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
            return response()->json(['success' => false, 'message' => 'Material already added to this job.'], 422);
        }

        $job->materials()->attach($material->id, [
            'quantity' => $quantity,
            'total_weight' => $total_weight,
            'unit_book_price' => $material->unit_book_price,
            'total_cost' => $total_cost,
            'added_by' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Material added successfully.'], 200);
    }

    public function storePacking(Request $request, ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Create')) {
            abort(403);
        }
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot add packings to a closed job.'], 422);
        }

        $request->validate([
            'packing_id' => 'required|exists:scs_swp_packings,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $packing = ScsSwpPacking::with('items')->findOrFail($request->packing_id);
        $quantity = $request->quantity;

        // Check if packing already added to this job
        if ($job->packings()->where('packing_id', $packing->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Packing already added to this job.'], 422);
        }

        // Add the packing to the job
        $job->packings()->attach($packing->id, [
            'quantity' => $quantity,
            'added_by' => Auth::id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Packing added successfully.'], 200);
    }

    public function destroyMaterial(ScsJob $job, Material $material)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Delete')) {
            abort(403);
        }
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot delete materials from a closed job.'], 422);
        }

        if (!$job->materials()->where('material_id', $material->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Material not found in this job.'], 404);
        }

        $job->materials()->detach($material->id);

        return response()->json(['success' => true, 'message' => 'Material deleted successfully.'], 200);
    }

    public function destroyPacking(ScsJob $job, $packingId)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Delete')) {
            abort(403);
        }
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot delete packings from a closed job.'], 422);
        }

        if (!$job->packings()->where('packing_id', $packingId)->exists()) {
            return response()->json(['success' => false, 'message' => 'Packing not found in this job.'], 404);
        }

        $job->packings()->detach($packingId);

        return response()->json(['success' => true, 'message' => 'Packing deleted successfully.'], 200);
    }

    public function edit(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Update')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to update jobs.'], 403);
        }
        $job->load('contract');
        return response()->json([
            'id' => $job->id,
            'project_id' => $job->project_id,
            'project_name' => $job->contract->Name ?? '',
            'form_type' => $job->form_type,
            'building_type' => $job->building_type,
            'building_length' => $job->building_length,
            'building_width' => $job->building_width,
            'revision_number' => $job->revision_number,
            'notes' => $job->notes,
            'has_crane' => $job->has_crane,
            'has_mezzanine' => $job->has_mezzanine
        ], 200);
    }

    public function update(Request $request, ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Update')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to update jobs.'], 403);
        }

        $request->validate([
            'project_id' => ['required', 'exists:Contract,ContractID'],
            'form_type' => ['required', 'in:job,quotation'],
            'building_type' => 'required',
            'building_length' => 'required|numeric',
            'building_width' => 'required|numeric',
            'revision_number' => 'required|integer',
            'total_cost' => 'sometimes|nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        // Check for duplicate project_id (excluding current job)
        $existingJob = ScsJob::where('project_id', $request->project_id)->where('id', '!=', $job->id)->first();
        if ($existingJob) {
            return response()->json([
                'success' => false,
                'message' => __('A job with this project ID already exists.')
            ], 422);
        }

        $job->project_id = $request->project_id;
        $job->form_type = $request->form_type;
        $job->building_type = $request->building_type;
        $job->building_length = $request->building_length;
        $job->building_width = $request->building_width;
        $job->revision_number = $request->revision_number;
        $job->notes = $request->notes;
        $job->has_crane = $request->has('has_crane') ? 1 : 0;
        $job->has_mezzanine = $request->has('has_mezzanine') ? 1 : 0;
        if ($request->filled('total_cost')) {
            $job->total_cost = $request->total_cost;
        }
        $job->updated_by = Auth::id();

        if ($job->save()) {
            return response()->json([
                'success' => true,
                'message' => ($request->form_type === 'quotation' ? 'Quotation' : 'Job') . ' updated successfully.'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => __('Failed to update job.')
        ], 500);
    }

    public function convertToJob(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Update')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to update jobs.'], 403);
        }

        if ($job->form_type !== 'quotation') {
            return response()->json(['success' => false, 'message' => 'This record is not a quotation.'], 422);
        }

        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot convert a closed quotation.'], 403);
        }

        $job->form_type = 'job';
        $job->updated_by = Auth::id();

        if ($job->save()) {
            return response()->json([
                'success' => true,
                'message' => 'Quotation converted to job successfully.'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to convert quotation to job.'
        ], 500);
    }

    public function destroy(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Delete')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: You do not have permission to delete jobs.'
            ], 403);
        }

        if ($job->materials()->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('Cannot delete job because it has associated materials.')
            ], 422);
        }

        if ($job->delete()) {
            return response()->json([
                'success' => true,
                'message' => ($job->form_type === 'quotation' ? 'Quotation' : 'Job') . ' deleted successfully.'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => __('Failed to delete job.')
        ], 500);
    }

    public function close(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Update')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: You do not have permission to delete jobs.'
            ], 403);
        }
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => ($job->form_type === 'quotation' ? 'Quotation' : 'Job') . ' is already closed.'], 422);
        }

        $job->is_closed = true;
        $job->closed_at = now();
        $job->closed_by = Auth::id();
        $job->save();

        return response()->json(['success' => true, 'message' => ($job->form_type === 'quotation' ? 'Quotation' : 'Job') . ' closed successfully.'], 200);
    }

    public function uploadDesignFile(Request $request, ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Update')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to update jobs.'], 403);
        }

        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Cannot upload files to a closed ' . ($job->form_type === 'quotation' ? 'quotation' : 'job') . '.'], 403);
        }

        $request->validate([
            'design_file' => 'required|file|mimes:pdf,zip,txt|max:2048',
            'file_type' => 'required|in:MBS,Staad,Sap',
        ]);

        $file = $request->file('design_file');
        $filePath = $file->store('design_files', 'public');

        $designFile = new JobDesignFile([
            'job_id' => $job->id,
            'file_path' => $filePath,
            'file_type' => $request->file_type,
            'original_file_name' => $file->getClientOriginalName(),
            'added_by' => Auth::id(),
        ]);
        $designFile->save();

        return response()->json(['success' => true, 'message' => 'Design file uploaded successfully.'], 200);
    }

    public function exportPdf(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to read jobs.'], 403);
        }

        $job->load('contract');

        $job->load('materials.category');
        $totalMaterialsCost = $job->materials->sum('pivot.total_cost');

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

        $html = view('scs::jobs.pdf', compact('job', 'totalMaterialsCost'))->render();
        $mpdf->WriteHTML($html);

        $fileName = ($job->form_type === 'quotation' ? 'Quotation' : 'Job') . '_' . $job->contract->Name . '_Report_' . time() . '.pdf';
        $filePath = 'public/pdf_reports/' . $fileName;
        Storage::put($filePath, $mpdf->Output('', 'S'));
        $job->pdf_path = $filePath;
        $job->save();

        return Storage::download($filePath, ($job->form_type === 'quotation' ? 'Quotation' : 'Job') . '_' . $job->contract->Name . '_Report.pdf');
    }

    public function exportEstimate(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to read jobs.'], 403);
        }

        $job->load('materials.category', 'contract');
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

        return $mpdf->Output('Estimate_' . $job->contract->Name . '.pdf', 'D');
    }

    public function exportQuoteFact(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to read jobs.'], 403);
        }

        $job->load('materials.category', 'contract');

        $totalSteelWeight = $job->materials->sum('pivot.total_weight');

        $materialsByParentCategory = $job->materials
            ->groupBy('category.parent_category')
            ->map(function ($materials, $parentCategory) {
                return [
                    'parent_category' => $parentCategory,
                    'total_weight' => $materials->sum('pivot.total_weight'),
                    'total_cost' => $materials->sum('pivot.total_cost'),
                    'materials' => $materials->map(function ($material) {
                        return [
                            'name' => $material->name,
                            'category_name' => $material->category->name,
                            'total_weight' => $material->pivot->total_weight,
                            'total_cost' => $material->pivot->total_cost,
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

        return $mpdf->Output('QuoteFact_' . $job->contract->Name . '.pdf', 'D');
    }

    public function readStaadAnalysis(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('SCS Jobs', 'Read')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized: You do not have permission to read jobs.'], 403);
        }

        $staadFile = $job->designFiles()
            ->where('file_type', 'Staad')
            ->latest()
            ->first();

        if (!$staadFile || !Storage::exists($staadFile->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'No Staad analysis file found for this job.'
            ], 404);
        }

        try {
            $fileContent = Storage::get($staadFile->file_path);

            $analysisData = [
                'file_info' => [
                    'units' => null,
                    'length_unit' => null,
                    'force_unit' => null
                ],
                'load_cases' => [],
                'member_forces' => [],
                'beam_properties' => []
            ];

            $lines = explode("\n", $fileContent);
            $currentSection = null;
            $currentLoadCase = null;

            foreach ($lines as $line) {
                $line = trim($line);

                if (preg_match('/UNIT\s+(FEET|METER)/', $line, $matches)) {
                    $analysisData['file_info']['units'] = $matches[1];
                    $analysisData['file_info']['length_unit'] = ($matches[1] === 'FEET') ? 'ft' : 'm';
                    $analysisData['file_info']['force_unit'] = ($matches[1] === 'FEET') ? 'KIP' : 'KN';
                }

                if (preg_match('/LOAD\s+CASE\s+(\d+)/', $line, $matches)) {
                    $currentLoadCase = $matches[1];
                    $analysisData['load_cases'][$currentLoadCase] = [
                        'number' => $currentLoadCase,
                        'title' => '',
                        'forces' => []
                    ];
                }

                if (strpos($line, 'MEMBER FORCE') !== false) {
                    $currentSection = 'member_forces';
                    continue;
                }

                if (preg_match('/MEMBER\s+(\d+)\s+PROPERTY/', $line, $matches)) {
                    $memberNo = $matches[1];
                    if (preg_match('/WIDTH\s+(\d+\.?\d*)\s+DEPTH\s+(\d+\.?\d*)/', $line, $propMatches)) {
                        $analysisData['beam_properties'][$memberNo] = [
                            'width' => floatval($propMatches[1]),
                            'depth' => floatval($propMatches[2])
                        ];
                    }
                }

                if ($currentSection === 'member_forces' && preg_match('/^\d+/', $line)) {
                    $values = preg_split('/\s+/', $line);
                    if (count($values) >= 7) {
                        $analysisData['member_forces'][] = [
                            'member' => intval($values[0]),
                            'axial_force' => floatval($values[1]),
                            'shear_y' => floatval($values[2]),
                            'shear_z' => floatval($values[3]),
                            'torsion' => floatval($values[4]),
                            'moment_y' => floatval($values[5]),
                            'moment_z' => floatval($values[6])
                        ];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'data' => $analysisData,
                'filename' => $staadFile->original_file_name
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error parsing Staad analysis file: ' . $e->getMessage()
            ], 500);
        }
    }
}
