<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleOwnershipStatus;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Http\Requests\UpdateVehicleOwnershipStatusRequest;
use Modules\Vms\Http\Requests\VehicleOwnershipStatusRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleOwnershipStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Read') && !Auth::user()->hasPermission('Ownership Statuses','Create')){
            abort(403);
        }
        $vOwnershipStatuses     = VehicleOwnershipStatus::with('user');
        $pageTitle= __('vms::vehicle.vehicles_ownership_statuses');
        if($request->ajax()){
            return DataTables::of($vOwnershipStatuses)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_ownership_status_id' , $row->id)->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleOwnershipStatus_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count(($vehicles))?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleOwnershipStatus.destroy', ['id' => $row->id]) . '" >'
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
        return view('vms::vOwnershipStatuses.index',compact(['pageTitle','vOwnershipStatuses']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleOwnershipStatusRequest $request)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Create')){
            abort(403);
        }

        $vOwnershipStatus = new VehicleOwnershipStatus([
            'vehicle_ownership_status_ar'   =>$request->vehicle_ownership_status_ar,
            'vehicle_ownership_status_en'   =>$request->vehicle_ownership_status_en,
            'added_by'          =>Auth::user()->id
        ]);

        try {
            if($vOwnershipStatus->save()){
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
        if(!Auth::user()->hasPermission('Ownership Statuses','Update')){
            abort(403);
        }
        $vehicleOwnershipStatus= VehicleOwnershipStatus::find($request->id);
        return response()->json($vehicleOwnershipStatus);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleOwnershipStatusRequest $request)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Update')){
            abort(403);
        }

        $vehicleOwnershipStatus= VehicleOwnershipStatus::find($request->vehicleOwnershipStatus_id);

        $vehicleOwnershipStatus->vehicle_ownership_status_ar = $request->vehicle_ownership_status_ar;
        $vehicleOwnershipStatus->vehicle_ownership_status_en = $request->vehicle_ownership_status_en;
        $vehicleOwnershipStatus->updated_by        = auth()->user()->id;

        try {
            if ($vehicleOwnershipStatus->save()) {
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
        if(!Auth::user()->hasPermission('Ownership Statuses','Delete')){
            abort(403);
        }
        $vehicleOwnershipStatus = VehicleOwnershipStatus::find($request->id);
        $vehicles = Vehicle::where('vehicle_ownership_status_id' , $request->id)->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used Ownership Statuses'),
            ],500);
        }

        if (!$vehicleOwnershipStatus) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleOwnershipStatus not Found'),
            ],404);
        }
        try {
            if ($vehicleOwnershipStatus->delete()) {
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
