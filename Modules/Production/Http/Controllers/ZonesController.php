<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Zone;

class ZonesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Zones', 'Read') && !Auth::user()->hasPermission('Zones', 'Create')) {
            abort(403);
        }
        $jobs  = Job::with('contract.customer')->latest()->get();
        $zones = Zone::with('buildings','job.contract.customer')->latest()->get();
        $pageTitle  = 'Zones';
        return view('production::zones.index',compact('pageTitle','zones','jobs'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Zones', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'name' => 'required|min:3'
        ]);
        $duplicate = Zone::where([
            ['job_id', $request->job_id],
            ['name', $request->name]])->first();

       if($duplicate){
            return back()->withErrors(['error'=>'You already added this zone before, for this Job.']);
        }

        $zone = Zone::create([
            'job_id' => request('job_id'),
            'name' =>request('name'),
            'created_by' => auth()->user()->id
        ]);

        if ($zone) {
            return back()->with(['success_msg' => 'Zone has been created successfully']);
        }
        return back()->withErrors(['msg' => 'Failed to create Zone']);

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Zones', 'Update')) {
            abort(403);
        }
        $pageTitle = "Edit Zone";
        $jobs  = Job::with('contract.customer')->latest()->get();
        $zone = Zone::findOrFail($id);
        return view('production::zones.edit',compact(['zone','pageTitle','jobs']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Zone $zone)
    {
        if (!Auth::user()->hasPermission('Zones', 'Update')) {
            abort(403);
        }
        $request->validate([
            'job_id' => 'required|integer|exists:jobs,id',
            'name'=>'required|min:3'
        ]);

        if($zone->job_id == $request->job_id && $zone->name == $request->name){
            return back()->withErrors(['error'=>'You have no changes to be applied to zone']);
        }

        $duplicateZone = Zone::where('job_id', $request->job_id)->where('name', $request->name)->first();

        if($duplicateZone){
            return back()->withErrors(['error'=> 'You already added this zone before.']);
        }

        $zone->job_id = $request->job_id;
        $zone->name= $request->name;
        $zone->updated_by= auth()->user()->id;

        if($zone->save()){
            return redirect(route('zones.index'))->with(['success_msg'=>"Zone has been updated"]);
        }

        return back()->withErrors(["error"=>"Failed To Update Zone"])->withInput();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function delete($id)
    {
        if (!Auth::user()->hasPermission('Zones', 'Delete')) {
            abort(403);
        }
        $zone= Zone::findOrFail($id);
        $buildings = $zone->buildings;
        if(count($buildings)){
            return back()->withErrors(['error'=>"Cannot delete Zone with existing buildings"]);
        }

        if($zone->delete())
        {
            return back()->with('success_msg','Zone has been deleted successfully');
        }
        return back()->withErrors(['error'=>'Failed to delete Zone']);
    }

    public function getZonesByJob(Request $request){
        if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }
        $request->validate([
            'id'=>'required|integer|exists:jobs'
        ]);

        return Job::find($request->id)->zones;
    }
}
