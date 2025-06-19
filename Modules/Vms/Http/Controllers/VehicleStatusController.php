<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleStatus;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Http\Requests\UpdateVehicleStatusRequest;
use Modules\Vms\Http\Requests\VehicleStatusRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Read') && !Auth::user()->hasPermission('Vehicles Statuses','Create')){
            abort(403);
        }
        $vStatuses     = VehicleStatus::with('user');
        $pageTitle= __('vms::vehicle.vehicles_statuses');
        if($request->ajax()){
            return DataTables::of($vStatuses)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_status_id', $row->id)->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleStatus_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count(($vehicles)) ?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleStatus.destroy', ['id' => $row->id]) . '" >'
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
        return view('vms::vStatuses.index',compact(['pageTitle','vStatuses']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleStatusRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Create')){
            abort(403);
        }

        $vStatus = new VehicleStatus([
            'vehicle_status_ar'   =>$request->vehicle_status_ar,
            'vehicle_status_en'   =>$request->vehicle_status_en,
            'added_by'          =>Auth::user()->id
        ]);

        try {
            if($vStatus->save()){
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
        if(!Auth::user()->hasPermission('Vehicles Statuses','Update')){
            abort(403);
        }
        $vehicleStatus= VehicleStatus::find($request->id);
        return response()->json($vehicleStatus);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleStatusRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Update')){
            abort(403);
        }

        $vehicleStatus= VehicleStatus::find($request->vehicleStatus_id);
        $vehicleStatus->vehicle_status_ar = $request->vehicle_status_ar;
        $vehicleStatus->vehicle_status_en = $request->vehicle_status_en;
        $vehicleStatus->updated_by        = auth()->user()->id;

        try {
            if ($vehicleStatus->save()) {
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
     * @return JsonResponse
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Delete')){
            abort(403);
        }
        $vehicleStatus = VehicleStatus::find($request->id);
        $vehicles = Vehicle::where('vehicle_status_id', $request->id)->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used vehicle status'),
            ],500);
        }
        if (!$vehicleStatus) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('VehicleServiceLocation not Found'),
            ],404);
        }
        try {
            if ($vehicleStatus->delete()) {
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
