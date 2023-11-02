<?php

namespace Modules\Vms\Http\Controllers;

use App\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Location;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Http\Requests\LocationRequest;
use Modules\Vms\Http\Requests\UpdateLocationRequest;
use Yajra\DataTables\Facades\DataTables;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicle Locations','Read') && !Auth::user()->hasPermission('Vehicle Locations','Create')){
            abort(403);
        }

        $cities = City::all();
        $locations = Location::with('user');
        $pageTitle= __('vms::vehicle.locations');
        $lang      = app()->getLocale();
        if($request->ajax()){
            return DataTables::of($locations)
                ->addColumn('options',function ($row) use($cities){
                   // $cities = City::all();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_trip_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count($cities)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('location.destroy', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>' : '');
                })
                ->editColumn('city.city_name_ar', function($row)use($lang){
                    return $lang == 'en' ? $row->city->city_name_en : $row->city->city_name_ar;
                })
                ->rawColumns(['options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::locations.index' , compact('pageTitle', 'cities', 'locations'));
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
    public function store(LocationRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicle Locations','Create')){
            abort(403);
        }

        $location = new Location();
        $location-> location_name_ar    = $request->location_name_ar;
        $location-> location_name_en    = $request->location_name_en;
        $location-> city_id             = $request-> city_id;
        $location-> added_by            = Auth::id();

        try {
            if($location->save()){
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
        $location= Location::with('city')->find($request->id);
        return response()->json($location);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(UpdateLocationRequest $request)
    {
        $location= Location::find($request->location_id);

        $location->city_id            = $request->city_id;
        $location->location_name_ar   = $request->location_name_ar;
        $location->location_name_en   = $request->location_name_en;
        $location->updated_by         = auth()->user()->id;

        try {
            if ($location->save()) {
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
        $location = Location::find($request->id);
        if (!$location) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.Location not Found'),
            ],404);
        }
        if ($location->city->count())
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used vehicle service location'),
            ],500);
        }
        try {
            if ($location->delete()) {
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
