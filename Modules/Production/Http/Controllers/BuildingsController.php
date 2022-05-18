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
        $pageTitle = "Buildings";
        $buildings = Building::with('zone.job.contract','user')->get();
        $zones    = Job::latest()->first()->zones;//Zone::all();
        $jobs      = Job::latest()->get();
        return view('production::buildings.index',compact('pageTitle', 'buildings' , 'zones', 'jobs' ));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string' ,
            'zone_id'    => 'required|integer|exists:zones,id' 
        ]);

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
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $building=Building::find($id) ;
        return view('building.edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $building=Building::find($id);
        $request->validate([
            'name'       => 'required|string' ,
            'zone_id'    => 'required|integer|exists:zones,id' 
        ]);
        $building->name = $request->name;
        $building->zone_id = $request->zone_id;
        $building->save();

        return redirect()->back();

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $building=Building::find($id);
        $building->delete();
        return redirect()->back();
    }


    public function getBuildingsByZone(Request $request){
        $request->validate([
            'id'=>'required|integer|exists:buildings'
        ]);

        return Zone::find($request->id)->buildings;
    }
}
