<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Route;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\Location;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Http\Requests\RoutesRequest;
use Modules\Vms\Http\Requests\UpdateRoutesRequest;
use Yajra\DataTables\Facades\DataTables;

class TripRouteController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Read') && !Auth::user()->hasPermission('Vehicle TripRoutes','Create')){
            abort(403);
        }
        $pageTitle= __('vms::vehicle.tripsRoutes');
        $locations = Location::with('city')->get();
        $tripRoutes = Route::with('startLocation','endLocation','user');
        $lang      = app()->getLocale();
        if($request->ajax()){
            return DataTables::of($tripRoutes)
                ->addColumn('options',function ($row) use($locations){
                    //$locations = Location::with('city')->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_tripRoute_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count($locations)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('tripRoute.destroy', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>' : '');
                })
//                ->filterColumn('startLocation.location_name_ar', function($query, $keyword) {
//                    $query->whereHas('startLocation',function($q)use($keyword){
//                        if(app()->getLocale() == 'en'){
//                            $q->where('location_name_en','like',"%{$keyword}%");
//                        }else{
//                            $q->where('location_name_ar','like',"%{$keyword}%");
//                        }
//                    });
//                })
//                ->filterColumn('endLocation.location_name_ar', function($query, $keyword) {
//                    $query->whereHas('endLocation',function($q)use($keyword){
//                        if(app()->getLocale() == 'en'){
//                            $q->where('location_name_en','like',"%{$keyword}%");
//                        }else{
//                            $q->where('location_name_ar','like',"%{$keyword}%");
//                        }
//                    });
//                })
                ->editColumn('startLocation.location_name_ar', function($row)use($lang){
                    return $lang == 'en' ? $row->startLocation->location_name_en : $row->startLocation->location_name_ar;
                })
                ->editColumn('endLocation.location_name_ar', function($row)use($lang){
                    return $lang == 'en' ? $row->endLocation->location_name_en : $row->endLocation->location_name_ar;
                })
                ->rawColumns(['options','startLocation.location_name_ar','endLocation.location_name_ar'])
                ->addIndexColumn()
                ->make(true);
        }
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
    public function store(RoutesRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Create')){
            abort(403);
        }

        if($request->end_location == $request->start_location)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.you can not choose the same location for the start and the end of route'),
            ],500);
        }

        $total_distance  = $request->going_distance  + $request->incoming_distance;
        $total_liter      = ((  $total_distance /$request->consumption_rate ) * $request->price_for_liter);
        $extra_cost_value = ($request -> extra_cost_value)/100;
        $extra_cost       =  $total_liter * $extra_cost_value;

        $rounding_value =  round(5.00 - fmod($total_liter* (1 + $extra_cost_value) , 5),2);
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
        try {
            if($tripRoute->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.added_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.add_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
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
    public function edit(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Read')){
            abort(403);
        }
        $tripRoute= Route::with('startLocation', 'endLocation')->find($request->id);
        return response()->json($tripRoute);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(UpdateRoutesRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicle TripRoutes','Update')){
            abort(403);
        }

        if($request->end_location == $request->start_location)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.you can not choose the same location for the start and the end of route'),
            ],500);
        }
        $tripRoute= Route::find($request->tripRoute_id);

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
        try {
            if ($tripRoute->save()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.updated_successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   =>  __('vms::vehicle.update_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Request $request)
    {
        $tripRoute = Route::find($request->id);
        if (!$tripRoute) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.TripRoute not Found'),
            ],404);
        }

        if ($tripRoute->startLocation->count() && $tripRoute->endLocation->count())
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used trip route'),
            ],500);
        }

        try {
            if ($tripRoute->delete()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }
    }
}
