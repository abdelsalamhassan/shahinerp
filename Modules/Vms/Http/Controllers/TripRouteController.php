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
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Read') && !Auth::user()->hasPermission('Vehicle TripRoutes','Create')){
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
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Create')){
            abort(403);
        }

        $request->validate([
            'start_location'      => "required|integer|unique:routes,start_location,NULL,id,end_location,{$request['end_location']}",
            'end_location'        => "required|integer|unique:routes,end_location,NULL,id,start_location,{$request['start_location']}",
            'going_distance'      => 'required|numeric|min:0.01',
            'incoming_distance'   => 'required|numeric|min:0.01',
            'total_distance'      => 'required|numeric|min:0.01',
            'price_for_liter'     => 'required|numeric|min:0.01',
            'total_liter'         => 'required|numeric|min:0.01',
            'normal_trip_cost'    => 'required|numeric|min:0.01',
            'consumption_rate'    => 'required|numeric|min:0.01',
            'extra_cost'          => 'required|numeric|min:0.01',
            'extra_cost_value'    => 'required|numeric|min:0.01',
            'rounding_value'      => 'required|numeric|min:0.01',
            'extra_trip_cost'     => 'required|numeric|min:0.01',
            'total_cost'          => 'required|numeric|min:0.01',
        ]);
        if($request->end_location == $request->start_location)
        {
            return back()->withErrors(['error_msg'=>'لا يمكن اختيار نفس الموقع للبداية والنهاية']);
        }

        $total_distance  = $request->going_distance  + $request->incoming_distance;
        $total_liter      = ((  $total_distance /$request->consumption_rate ) * $request->price_for_liter);
        $extra_cost_value = ($request -> extra_cost_value)/100;
        $extra_cost       =  $total_liter * $extra_cost_value;

        $rounding_value =  round(5.00 - fmod($total_liter* (1 + $extra_cost_value) , 5),2); //(1 + $extra_cost_value) Total percentage 100% = 100/100 = 1 ,$extra_cost_value 
        $total_cost     = round( $total_liter* (1 + $extra_cost_value)+  $rounding_value ) ;

        $tripRoute = new Route();
        $tripRoute-> start_location    = $request->start_location ;
        $tripRoute-> end_location      = $request->end_location  ;
        $tripRoute-> going_distance    = $request->going_distance  ;
        $tripRoute-> incoming_distance = $request->incoming_distance ;
        $tripRoute-> total_distance    = $total_distance;
        $tripRoute-> price_for_liter   = $request->price_for_liter;
        $tripRoute-> consumption_rate  = $request->consumption_rate ;
        $tripRoute-> total_liter       =   $total_liter;
        $tripRoute-> extra_cost_value  =   $request->extra_cost_value;
        $tripRoute-> extra_cost        =  $extra_cost;
        $tripRoute-> extra_cost_value  =  $request -> extra_cost_value;
        $tripRoute-> rounding_value    =  $rounding_value;
        $tripRoute->normal_trip_cost    = $request->normal_trip_cost ;
        $tripRoute->extra_trip_cost    = $request->extra_trip_cost ;
        $tripRoute->total_cost         = $total_cost;
        $tripRoute->added_by           = Auth::id();
        // dd( $tripRoute );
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
    public function edit(Route $tripRoute)
    {
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Read')){
            abort(403);
        }
        $pageTitle = '';
        $locations = Location::with('city')->get();
        // dd($tripRoute);
        return view('vms::tripRoutes.edit', compact('pageTitle', 'locations','tripRoute'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Route $tripRoute)
    {
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Update')){
            abort(403);
        }

        $request->validate([
            'start_location'      => "required|integer|unique:routes,start_location,{$tripRoute->id},id,end_location,{$request['end_location']}",
            'end_location'        => "required|integer|unique:routes,end_location,{$tripRoute->id},id,start_location,{$request['start_location']}",
            'going_distance'      => 'required|numeric|min:0.01',
            'incoming_distance'   => 'required|numeric|min:0.01',
            'total_distance'      => 'required|numeric|min:0.01',
            'price_for_liter'     => 'required|numeric|min:0.01',
            'total_liter'         => 'required|numeric|min:0.01',
            'normal_trip_cost'    => 'required|numeric|min:0.01',
            'consumption_rate'    => 'required|numeric|min:0.01',
            'extra_cost'          => 'required|numeric|min:0.01',
            'extra_cost_value'    => 'required|numeric|min:0.01',
            'extra_cost_value'    => 'required|numeric|min:0.01',
            'rounding_value'      => 'required|numeric|min:0.01',
            'extra_trip_cost'     => 'required|numeric|min:0.01',
            'total_cost'          => 'required|numeric|min:0.01',
        ]);
        if($request->end_location == $request->start_location)
        {
            return back()->withErrors(['error_msg'=>'لا يمكن اختيار نفس الموقع للبداية والنهاية']);
        }

        $total_distance = $request->going_distance  + $request->incoming_distance;
        $total_liter    = ((  $total_distance /$request->consumption_rate ) * $request->price_for_liter);
        $extra_cost_value = ($request -> extra_cost_value)/100;
        $extra_cost     =  $total_liter *$extra_cost_value;
        $rounding_value =  round(5.00 - fmod($total_liter* (1 + $extra_cost_value) , 5),2);
        $total_cost     = round( $total_liter* ( 1 + $extra_cost_value ) +  $rounding_value ) ;

        $tripRoute-> start_location    = $request->start_location ;
        $tripRoute-> end_location      = $request->end_location  ;
        $tripRoute-> going_distance    = $request->going_distance  ;
        $tripRoute-> incoming_distance = $request->incoming_distance ;
        $tripRoute-> total_distance    = $total_distance;
        $tripRoute-> price_for_liter   = $request->price_for_liter;
        $tripRoute-> consumption_rate  = $request->consumption_rate ;
        $tripRoute-> total_liter       =   $total_liter;
        $tripRoute-> extra_cost_value  = $request->extra_cost_value;
        $tripRoute-> extra_cost        =  $extra_cost;
        $tripRoute-> extra_cost_value  =  $request -> extra_cost_value;
        $tripRoute-> rounding_value    =  $rounding_value;
        $tripRoute->normal_trip_cost    = $request->normal_trip_cost ;
        $tripRoute->extra_trip_cost    = $request->extra_trip_cost ;
        $tripRoute->total_cost         = $total_cost;
        $tripRoute->added_by           = Auth::id();
        //    dd( $tripRoute);
        if($tripRoute->save()){
           return redirect(url('vms/tripRoutes'))->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
              return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة']);
        }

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
