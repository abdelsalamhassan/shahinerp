<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleServiceLocation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\UpdateVehicleServiceLocationRequest;
use Modules\Vms\Http\Requests\VehicleServiceLocationRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleServiceLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Service Locations','Read') && !Auth::user()->hasPermission('Service Locations','Create')){
            abort(403);
        }
        $vServiceLocations        = VehicleServiceLocation::with('user');
        $pageTitle= __('vms::vehicle.vehicles_services_locations');
        if($request->ajax()){
            return DataTables::of($vServiceLocations)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_service_location_id', $row->id)->get();

                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleServiceLocation_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count($vehicles)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleServiceLocation.destroy', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>':'');
                })
                ->rawColumns(['options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vServiceLocations.index',compact(['pageTitle','vServiceLocations']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleServiceLocationRequest $request)
    {
        if(!Auth::user()->hasPermission('Service Locations','Create')){
            abort(403);
        }

        $vServiceLocations = new VehicleServiceLocation([
            'vehicle_service_location_ar'      =>$request->vehicle_service_location_ar,
            'vehicle_service_location_en'      =>$request->vehicle_service_location_en,
            'added_by'                          =>Auth::user()->id
        ]);

        try {
            if($vServiceLocations->save()){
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
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Request $request)
    {
        if(!Auth::user()->hasPermission('Service Locations','Update')){
            abort(403);
        }
        $vehicleServiceLocation= VehicleServiceLocation::find($request->id);
        return response()->json($vehicleServiceLocation);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleServiceLocationRequest $request)
    {
        if(!Auth::user()->hasPermission('Service Locations','Update')){
            abort(403);
        }
        $vehicleServiceLocation= VehicleServiceLocation::find($request->vehicleServiceLocation_id);

        $vehicleServiceLocation->vehicle_service_location_ar = $request->vehicle_service_location_ar;
        $vehicleServiceLocation->vehicle_service_location_en = $request->vehicle_service_location_en;
        $vehicleServiceLocation->updated_by        = auth()->user()->id;

        try {
            if ($vehicleServiceLocation->save()) {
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
     * @return Response
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Service Locations','Delete')){
            abort(403);
        }
        $vehicleServiceLocation = VehicleServiceLocation::find($request->id);
        $vehicles = Vehicle::where('vehicle_service_location_id', $request->id)->get();

        if (!$vehicleServiceLocation) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleServiceLocation not Found'),
            ],404);
        }

        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used vehicle service location'),
            ],500);
        }

        try {
            if ($vehicleServiceLocation->delete()) {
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
