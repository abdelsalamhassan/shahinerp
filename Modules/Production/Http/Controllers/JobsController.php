<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Job;
use Modules\Strumis\Entities\Contract;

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
        $jobs       = Job::with('zones.buildings','contract.customer')->latest()->get();
        $pageTitle  = 'Jobs';
        // dd($jobs);
        return view('production::jobs.index',compact('pageTitle','contracts','jobs'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Create')) {
            abort(403);
        }
        $request->validate([
            'project_id' => 'required|exists:Contract,ContractID'
        ]);

        $target = Job::where('project_id', $request->project_id)->first();
        if($target){
            return back()->withErrors(['error'=> 'You already added this job before.']);
        }

        $job = Job::create([
            'project_id' => request('project_id'),
            'created_by' => auth()->user()->id
        ]);

        if ($job) {
            return back()->with(['success_msg' => 'Job has been created successfully']);
        }
        return back()->withErrors(['msg' => 'Failed to create job']);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403);
        }
        $pageTitle = "Edit Job";
        $contracts  = Contract::with('customer')->latest()->get();
        $job = Job::findOrFail($id);
        return view('production::jobs.edit',compact(['job','pageTitle','contracts']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Job $job)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Update')) {
            abort(403);
        }
        $request->validate([
            'project_id' => 'required|integer|exists:Contract,ContractID'
        ]);

        if($job->project_id == $request->project_id){
            return back()->withErrors(['error'=> 'You have no changes to be applied to job']);
        }

        $updateJob = Job::where('project_id', $request->project_id)->first();
        if($updateJob){
            return back()->withErrors(['error'=> 'You already added this job before.']);
        }

        $job->project_id = $request->project_id;
        $job->updated_by = auth()->user()->id;

        if($job->save()){
            return redirect(route('jobs.index'))->with(['success_msg'=>"Job has been updated"]);
        }

        return back()->withErrors(["error"=>"Failed To Update Job"])->withInput();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function delete($id)
    {
        if (!Auth::user()->hasPermission('Jobs', 'Delete')) {
            abort(403);
        }
        $job= Job::findOrFail($id);
        $zones = $job->zones;
        if(count($zones)) {
            return back()->withErrors(['error'=>"Cannot delete Job with existing zones"]);
        }
        if($job->delete())
        {
            return back()->with('success_msg','Job has been deleted successfully');
        }
        return back()->withErrors(['error'=>'Failed to delete Job']);
    }
}
