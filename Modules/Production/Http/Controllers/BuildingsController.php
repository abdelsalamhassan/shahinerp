<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Zone;

class BuildingsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Buildings', 'Read') && !Auth::user()->hasPermission('Buildings', 'Create')) {
            abort(403);
        }
        $pageTitle = __('production::production.All Buildings');
        $buildings = Building::with('zone.job.contract','user')->get();
        $zones     = Job::latest()->first()->zones??[];
        $jobs      = Job::latest()->get();
        return view('production::buildings.index',compact('pageTitle', 'buildings' , 'zones', 'jobs' ));
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Create')) {
            abort(403);
        }
        $request->validate([
            'name'       => 'required|string' ,
            'zone_id'    => 'required|integer|exists:zones,id'
        ]);

        $exists = Building::where([
            ['zone_id',$request->zone_id],
            ['name',$request->name]
        ])->first();

        if($exists){
            return back()->withErrors(['error'=>'Building already exists']);
        }
        $building = Building::create([
            'name'            => $request->name ,
            'zone_id'         => $request->zone_id,
            'created_by'      => Auth::id()
        ]);

        if(!$building){
            return back()->withErrors(['error'=>'Failed to insert New building']);
        }

        return back()->with(['success_msg'=>'Building has been added successfully']);

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Update')) {
            abort(403);
        }
        $building=Building::findOrFail($id) ;
        $building->load('zone.job.zones');
        $pageTitle  = "Edit Building";
        $jobs       = Job::latest()->get();
        $zones      = $building->zone->job->zones;
        return view('production::buildings.edit',compact('building','pageTitle','zones','jobs'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Update')) {
            abort(403);
        }
        $request->validate([
            'name'       => 'required|string' ,
            'zone_id'    => 'required|integer|exists:zones,id'
        ]);
        $exists = Building::where([
            ['zone_id',$request->zone_id],
            ['name',$request->name]
        ])->first();

        if($exists){
            return back()->withErrors(['error'=>'Building already exists']);
        }
        $building=Building::findOrFail($id);
        $building->name = $request->name;
        $building->zone_id = $request->zone_id;
        $building->updated_by= auth()->user()->id;
        if($building->save()){
            return redirect(route('buildings.index'))->with(['success_msg'=>"Building dataa has been updated"]);
        }

        return back()->withErrors(['error'=>"Failed to update building data"]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Delete')) {
            abort(403);
        }
        $building=Building::findOrFail($id);

        $pieceMarks = $building->pieceMarks;
        if(count($pieceMarks)){
            return back()->withErrors(['Error'=>"Cannot Delete Building With Existsing Pieces"]);
        }
        $building->delete();
        return back()->with(['success_msg'=>"Building has been deleted succe"]);
    }


    public function getBuildingsByZone(Request $request){
        if (!Auth::user()->hasPermission('Buildings', 'Read')) {
            abort(403);
        }
        $request->validate([
            'id'=>'required|integer|exists:zones'
        ]);

        return Zone::find($request->id)->buildings;
    }
}