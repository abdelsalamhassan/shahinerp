<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Vms\Entities\Route;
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
        if(!Auth::user()->hasPermission('Vehicle TripRoute','Read') && !Auth::user()->hasPermission('Vehicle TripRoute','Create')){
            abort(403);
        }
        
        $pageTitle = 'المواقع';
        $tripRoutes = Route::all();
        $locations = Location::with('city')->get();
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
        if(!Auth::user()->hasPermission('Vehicle TripRoute','Create')){
            abort(403);
        }
       
        $request->validate([
            'start_location'      => 'required|exists:locations,id',
            'end_location'        => 'required|exists:locations,id',
            'going_distance'      => 'required',
            'incoming_distance'   => 'required',
            'total_distance'      => 'required',
            'price_for_liter'     => 'required',
            'total_liter'         => 'required',
            'normal_trip_cost'    => 'required',
            'consumption_rate'    => 'required',
            'extra_cost'          => 'required',
            'rounding_value'      => 'required',
            'extra_trip_cost'     => 'required',
            'total_cost'          => 'required',
        ]);

        $total_distance = $request->going_distance  + $request->incoming_distance;
        $total_liter    = ((  $total_distance /$request->consumption_rate ) * $request->price_for_liter);
        $extra_cost     =  $total_liter *0.1;
        $rounding_value =  round(5.00 - fmod($total_liter* 1.1 , 5),2);
        $total_cost     = round( $total_liter* 1.1 +  $rounding_value ) ;

        $tripRoute = new Route();
        $tripRoute-> start_location    = $request->start_location ;
        $tripRoute-> end_location      = $request->end_location  ;
        $tripRoute-> going_distance    = $request->going_distance  ;
        $tripRoute-> incoming_distance = $request->incoming_distance ;
        $tripRoute-> total_distance    = $total_distance;
        $tripRoute-> price_for_liter   = $request->price_for_liter;
        $tripRoute-> consumption_rate  = $request->consumption_rate ;
        $tripRoute-> total_liter       =   $total_liter;
        $tripRoute-> extra_cost        =  $extra_cost;
        $tripRoute-> rounding_value    =  $rounding_value;
        $tripRoute->normal_trip_cost    = $request->normal_trip_cost ;
        $tripRoute->extra_trip_cost    = $request->extra_trip_cost ;
        $tripRoute->total_cost         = $total_cost;
        $tripRoute->added_by           = Auth::id();
        //    dd( $tripRoute);
        if($tripRoute->save()){
           return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
              return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة']);
        }
        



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
