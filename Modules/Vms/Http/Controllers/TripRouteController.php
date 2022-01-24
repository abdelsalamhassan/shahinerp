<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Vms\Entities\Routes;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\Location;
use Illuminate\Support\Facades\Auth;

class TripRouteController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('VMS TripRoutes','Read')){
            abort(403);
        }
        $pageTitle = 'المواقع';
        $tripRoutes = Routes::all();
        $locations = Location::all();
        return view('vms::tripRoutes.index' , compact('pageTitle', 'tripRoutes', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('vms::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('VMS TripRoutes','Create')){
            abort(403);
        }
        $request->validate([
            'start_location'      => 'required|exists:locations,id',
            'end_location'        => 'required|exists:locations,id',
            'going_distance'      => 'required',
            'incoming_distance'   => 'required',
            'total_distance'   => 'required',
            'price_for_liter'     => 'required',
            'total_liter'         => 'required',
            'total_cost'          => 'required',
            'normal_trip_cost'    => 'required',
             // 'consumption_rate'    => 'required',
            // 'extra_cost'          => 'required',
            // 'rounding_value'            => 'required',
            // 'extra_trip_cost'          => 'required',
        ]);
        $tripRoute = new Routes();
        $tripRoute-> start_location    = $request->start_location ;
        $tripRoute-> end_location      = $request->end_location  ;
        $tripRoute-> going_distance    = $request->going_distance  ;
        $tripRoute-> incoming_distance = $request->incoming_distance ;
        $tripRoute-> total_distance    = $request->total_distance;
        $tripRoute-> price_for_liter   = $request->price_for_liter;
        $tripRoute-> total_liter       = $request->total_liter;
        $tripRoute-> total_cost        = $request->total_cost;
        $tripRoute-> normal_trip_cost  = $request->normal_trip_cost;



    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('vms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('vms::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
