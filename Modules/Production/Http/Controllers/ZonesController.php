<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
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
        $jobs  = Job::latest()->get();
        $zones = Zone::with('buildings','job.contract.customer')->latest()->get();
        $pageTitle  = 'Jobs';
        return view('production::zones.index',compact('pageTitle','zones','jobs'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::zones.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'name' => 'required|min:3'
        ]);

//        $duplicate = Zone::where('job_id', $request->job_id)->where('name', $request->name)->first();
        $duplicate = Zone::where([
            ['job_id', $request->job_id],
            ['name', $request->name]
        ])->first();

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
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $zone= Zone::findOrFail($id);

        return view('production::zones.show',compact('zone'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $pageTitle = "Edit Zone";
        $jobs  = Job::latest()->get();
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
        $request->validate([
            'job_id' => 'required|integer|exists:jobs,id',
            'name'=>'required|min:3',
            'updated_by' => auth()->user()->id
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
        $zone= Zone::findOrFail($id);

        $buildings = $zone->buildings;
       // dd($buildings);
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
        $request->validate([
            'id'=>'required|integer|exists:jobs'
        ]);

        return Job::find($request->id)->zones;
    }
}
