<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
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
        $contracts  = Contract::latest()->get();
        $jobs       = Job::with('zones.buildings','contract.customer')->latest()->get();
        $pageTitle  = 'Jobs';
        return view('production::jobs.index',compact('pageTitle','contracts','jobs'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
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
        $pageTitle = "Edit Job";
        $contracts  = Contract::latest()->get();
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
        $request->validate([
            'project_id' => 'required|integer|exists:Contract,ContractID',
            'updated_by' => auth()->user()->id
        ]);

        if($job->project_id == $request->project_id){
            return back()->withErrors(['error'=> 'You have no changes to be applied to job']);
        }

        $updateJob = Job::where('project_id', $request->project_id)->first();
        if($updateJob){
            return back()->withErrors(['error'=> 'You already added this job before.']);
        }

        $job->project_id = $request->project_id;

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
        $job= Job::findOrFail($id);
        $zones = $job->zones;
//      dd($zones,$zones->count(),$zones == true);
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
