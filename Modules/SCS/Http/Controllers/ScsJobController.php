<?php

namespace Modules\SCS\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\SCS\Entities\ScsJob;
use Yajra\DataTables\Facades\DataTables;

class ScsJobController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasPermission('Jobs', 'Read')) {
            abort(403);
        }
        $pageTitle = "Jobs";
        $lang = app()->getLocale();

        $jobs = ScsJob::with('addedBy')->select('scs_jobs.*');

        if (request()->ajax()) {
            return DataTables::of($jobs)
                // New 'status' column
                ->addColumn('status', function ($job) {
                    return $job->is_closed ? 'Closed' : 'Open';
                })
                ->addColumn('has_crane', function ($job) {
                    return $job->has_crane ? 'Yes' : 'No';
                })
                ->addColumn('has_mezzanine', function ($job) {
                    return $job->has_mezzanine ? 'Yes' : 'No';
                })

                ->addColumn('has_crane', function ($job) {
                    return $job->has_crane ? 'Yes' : 'No';
                })
                ->addColumn('has_mezzanine', function ($job) {
                    return $job->has_mezzanine ? 'Yes' : 'No';
                })
                ->addColumn('added_by', function ($job) {
                    return $job->addedBy->name ?? 'N/A';
                })
                ->addColumn('tbl_options', function ($job) {
                    $buttons = '
                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_job_btn" data-id="' . $job->id . '">
                            <i class="fa fa-pencil"></i>
                        </button>

                          <!-- Commented out Delete button -->
                            <!--
                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteJob" data-id="' . $job->id . '">
                                    <i class="fa fa-trash"></i>
                                </button>
                            -->
                   ';

                    // Add a "Close" button only if the job is not closed
                    if (!$job->is_closed) {
                        $buttons .= '
                        <button class="btn btn-warning btn-icon-anim btn-square btn-xsm closeJob" data-id="' . $job->id . '">
                            <i class="fa fa-lock"></i>
                        </button>';
                        }

                    // **New**: Add a "View" or "Show" button that redirects to the show page
                    $showUrl = route('scsJob.show', $job->id);
                    $buttons .= '
                    <a href="' . $showUrl . '" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                        <i class="fa fa-folder"></i>
                    </a>';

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
        // Convert checkboxes to boolean
        $job->has_crane       = $request->has('has_crane') ? 1 : 0;
        $job->has_mezzanine   = $request->has('has_mezzanine') ? 1 : 0;

        $job->added_by = Auth::id();
        $job->save();

        return response()->json(['success' => true, 'message' => 'Job created successfully']);
    }

    public function show(ScsJob $job)
    {
        // If you have permissions, check them here, e.g.:
        // if (!Auth::user()->hasPermission('Jobs', 'Read')) {
        //    abort(403);
        // }

        // Return a view for the show page
        return view('scs::jobs.show', compact('job'));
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
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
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
        ]);

        $job->job_number      = $request->job_number;
        $job->inquiry_number  = $request->inquiry_number;
        $job->client_name     = $request->client_name;
        $job->project_name    = $request->project_name;
        $job->building_type   = $request->building_type;
        $job->building_length = $request->building_length;
        $job->building_width  = $request->building_width;
        $job->revision_number = $request->revision_number;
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
//        if (!Auth::user()->hasPermission('Jobs', 'Close')) {
//            abort(403);
//        }
        if ($job->is_closed) {
            return response()->json(['success' => false, 'message' => 'Job is already closed']);
        }
        $job->is_closed = true;
        $job->closed_at = now();
        $job->closed_by = Auth::id();
        $job->save();

        return response()->json(['success' => true, 'message' => 'Job closed successfully']);
    }
}
