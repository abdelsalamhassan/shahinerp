<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Job;
use Modules\Production\Http\Requests\JobRequest;
use Modules\Strumis\Entities\Contract;
use Yajra\DataTables\Facades\DataTables;

class JobsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Jobs', 'Read') && !Auth::user()->hasPermission('Jobs', 'Create')) {
            abort(403);
        }
        $contracts  = Contract::with('customer')->latest()->get();
        $jobs       = Job::with('zones.buildings','contract.customer' , 'user')->latest()->get();
        $pageTitle  = __('production::production.All Jobs');
        if(request()->ajax()){
            return DataTables::of($jobs)
                ->addColumn('tbl_options' , function ($job){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_job_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('jobs.delete',['id' =>  $job->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteJob">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                // ->editColumn('company.name_ar', function($policy)use($lang){
                //     return $lang=='en'?$policy->company->name_en:$policy->company->name_ar;
                // })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        // dd($jobs);
        return view('production::jobs.index',compact('pageTitle','contracts','jobs'));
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
        // $request->validate([
        //     'project_id' => 'required|exists:Contract,ContractID'
        // ]);

        $target = Job::where('project_id', $request->project_id)->first();
        if($target){
           // return back()->withErrors(['error'=> 'You already added this job before.']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'You already added this job before',
            ],500);
        }
        try{
            $job = Job::create([
                'project_id' => request('project_id'),
                'created_by' => auth()->user()->id
            ]);
            if($job){
                //return back()->with(['success_msg' => 'Job has been created successfully']);
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.Record has been added successfully'),
                ],200);
            }else{
                 // return back()->withErrors(['msg' => 'Failed to create job']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('production::production.Adding has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.Adding has been failed'),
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
        //$pageTitle = "Edit Job";
        $contracts  = Contract::with('customer')->latest()->get();
        $job = Job::findOrFail($request->id);
        //return view('production::jobs.edit',compact(['job','pageTitle','contracts']));
        return response()->json($job);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(JobRequest $request)//, Job $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403);
        }
        // $request->validate([
        //     'project_id' => 'required|integer|exists:Contract,ContractID'
        // ]);
        $job = Job::findOrFail($request->id); 
        if($job->project_id == $request->project_id){
            //return back()->withErrors(['error'=> 'You have no changes to be applied to job']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   => 'You have no changes to be applied to job',
            ],500);
        }


        $job->project_id = $request->project_id;
        $job->updated_by = auth()->user()->id;
        try{
            if($job->save()){
                //return redirect(route('jobs.index'))->with(['success_msg'=>"Job has been updated"]);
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
            // if($job->save()){
            //     return redirect(route('jobs.index'))->with(['success_msg'=>"Job has been updated"]);
            // }

            // return back()->withErrors(["error"=>"Failed To Update Job"])->withInput();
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
                //return back()->withErrors(['error'=>"Cannot delete Job with existing zones"]);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => "Cannot delete Job with existing zones",
                ],500);
            }
            if($job->delete())
            {
                //return back()->with('success_msg','Job has been deleted successfully');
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
           
            

           // return back()->withErrors(['error'=>'Failed to delete Job']);
    }
}