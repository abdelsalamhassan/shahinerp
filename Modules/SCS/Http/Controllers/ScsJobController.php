<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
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
        $job->load('materials.category');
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

    public function exportPdf(ScsJob $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Read')) {
            abort(403, 'Unauthorized action.');
        }

        $job->load('materials.category');
        $totalMaterialsCost = $job->materials->sum(function ($material) {
            return $material->pivot->quantity * $material->unit_book_price;
        });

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

        return $mpdf->Output('Job_' . $job->job_number . '_Report.pdf', 'D');
    }
}
