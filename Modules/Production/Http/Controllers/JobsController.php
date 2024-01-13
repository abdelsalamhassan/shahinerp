<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Job;
use Modules\Production\Http\Requests\JobRequest;
use Modules\Strumis\Entities\Contract;
use Psy\Util\Json;
use Yajra\DataTables\Facades\DataTables;

class JobsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Jobs', 'Read') && !Auth::user()->hasPermission('Jobs', 'Create')) {
            abort(403);
        }
        $contracts  = Contract::with('customer')->latest()->get();
        $jobs       = Job::with('zones.buildings','contract.customer' , 'user');
        $pageTitle  = __('production::production.All Jobs');
        $lang       = app()->getLocale();
        $isSystemAdmin = Auth::user()->isSystemAdmin();
        if($isSystemAdmin){
            $jobs->withTrashed();
        }
        $jobs->select('jobs.*');
        if(request()->ajax()){
            return DataTables::of($jobs)
                ->addColumn('tbl_options' , function ($job){
                    if ($job->trashed()) {
                        return '
                        <form class="inline-block frm_restore_item" method="post" action="'.route('jobs.restore', $job->id).'" >'
                            . csrf_field()
                            . method_field('put') . '
                            <button type="button"  class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_restore_item" title="Restore Record">
                             <i class="fa fa-refresh"></i>
                            </button>
                        </form>';
                    } else {
                        return '
                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_job_btn" >
                                  <i class="fa fa-pencil"></i> </button>
                                  ' . '
                                <form class="inline-block frm_del_vClassification"   method="post"
                                      action="' . route('jobs.delete', ['id' => $job->id]) . '" >'
                            . csrf_field()
                            . method_field('delete') . '
                                <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteJob">
                                 <i class="fa fa-trash"></i>
                                </button>
                                </form>';
                    }
                })
                ->setRowClass(function ($job) {
                    return $job->trashed()? 'trashed' : '';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::jobs.index',compact('pageTitle','contracts','jobs' ,'lang'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(JobRequest $request)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Create')) {
            abort(403);
        }
        $target = Job::withTrashed()->where('project_id', $request->project_id)->first();
        if($target){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => $target->trashed()?__('production::production.Cannot_readd_removed_job'):__('production::production.job_added_before'),
            ],500);
        }
        try{
            $job = Job::create([
                'project_id'    => request('project_id'),
                'project_notes' => request('project_notes'),
                'created_by'    => auth()->user()->id
            ]);
            if($job){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.added_successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('production::production.adding_failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.adding_failed'),
            ],500);
        }

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Request $request)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403);
        }
        $contracts  = Contract::with('customer')->latest()->get();
        $job = Job::findOrFail($request->id);
        return response()->json($job);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(JobRequest $request)//, Job $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403);
        }
        $job = Job::findOrFail($request->id);
//        if($job->project_id == $request->project_id){
//            return response()->json([
//                'success'   => false,
//                'status'    => 500,
//                'errors'    => ['فشلت عملية التعديل'],
//                'message'   => __('production::production.You have no changes to be applied to job'),
//            ],500);
//        }

        $job->project_id    = $request->project_id;
        $job->project_notes = $request->project_notes;
        $job->updated_by    = auth()->user()->id;
        try{
            if($job->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.Record has been updated successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   => __('production::production.Updating has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.Updating has been failed'),
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function delete(Request $request)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Delete')) {
            abort(403);
        }
        $job= Job::findOrFail($request->id);
        try{
            $zones = $job->zones;
             if(count($zones)) {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('production::production.Cannot delete Job with existing zones'),
                ],500);
            }
            if($job->delete())
            {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('production::production.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.The deletion has been failed'),
            ],500);
        }

    }

    public function restore(Request $request,$id)
    {
        if (!Auth::user()->isSystemAdmin()) {
            abort(403);
        }
        $job = Job::onlyTrashed()->find($id);
        if (!$job) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('production::production.Deleted job not found'),
            ],500);
        }
        try {
            if ($job->restore()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Deleted job has been restored successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('production::production.Failed to restore deleted job'),
                ],400);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [__('production::production.unexpected_error')],
            ],500);
        }
    }
}
