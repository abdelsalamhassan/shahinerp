<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleOwner;
use Modules\Vms\Http\Requests\UpdateVehicleOwnerRequest;
use Modules\Vms\Http\Requests\VehicleOwnerRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleOwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Owners','Read') && !Auth::user()->hasPermission('Vehicles Owners','Create')){
            abort(403);
        }
        $vOwners        = VehicleOwner::with('user');
        $pageTitle= __('vms::vehicle.vehicles_owners');
        if($request->ajax()){
            return DataTables::of($vOwners)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_owner_id', $row->id)->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleOwner_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count(($vehicles)) ?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleOwner.destroy', ['id' => $row->id]) . '" >'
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
        return view('vms::vOwners.index',compact(['pageTitle','vOwners']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleOwnerRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Owners','Create')){
            abort(403);
        }

        $vOwner = new VehicleOwner([
            'vehicle_owner_name_ar'     =>$request->vehicle_owner_name_ar,
            'vehicle_owner_name_en'     =>$request->vehicle_owner_name_en,
            'vehicle_owner_identity'    =>$request->vehicle_owner_identity,
            'added_by'                  =>Auth::user()->id
        ]);

        try {
            if($vOwner->save()){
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
        if(!Auth::user()->hasPermission('Vehicles Owners','Update')){
            abort(403);
        }
        $vehicleOwner= VehicleOwner::find($request->id);
        return response()->json($vehicleOwner);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleOwnerRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Owners','Update')){
            abort(403);
        }
        $vehicleOwner= VehicleOwner::find($request->vehicleOwner_id);

        $vehicleOwner->vehicle_owner_name_ar    = $request->vehicle_owner_name_ar;
        $vehicleOwner->vehicle_owner_name_en    = $request->vehicle_owner_name_en;
        $vehicleOwner->vehicle_owner_identity   = $request->vehicle_owner_identity;
        $vehicleOwner->updated_by        = auth()->user()->id;

        try {
            if ($vehicleOwner->save()) {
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
        if(!Auth::user()->hasPermission('Vehicles Owners','Delete')){
            abort(403);
        }
        $vehicleOwner = VehicleOwner::find($request->id);
        $vehicles = Vehicle::where('vehicle_owner_id', $request->id)->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.Can not delete used vehicle owner'),
            ],404);
        }
        if (!$vehicleOwner) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleOwner not Found'),
            ],500);
        }
        try {
            if ($vehicleOwner->delete()) {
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
