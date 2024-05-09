<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleInsuranceType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\UpdateVehicleInsuranceTypeRequest;
use Modules\Vms\Http\Requests\VehicleInsuranceTypeRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleInsuranceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Read') && !Auth::user()->hasPermission('Insurance Types','Create')){
            abort(403);
        }
        $vInsuranceTypes        = VehicleInsuranceType::with('user');
        $pageTitle= __('vms::vehicle.vehicles_insurance_types');
        if($request->ajax()){
            return DataTables::of($vInsuranceTypes)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_insurance_type_id', $row->id)->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleInsuranceType_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count($vehicles)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleInsuranceType.destroy', ['id' => $row->id]) . '" >'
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
        return view('vms::vInsuranceTypes.index',compact(['pageTitle','vInsuranceTypes']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleInsuranceTypeRequest $request)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Create')){
            abort(403);
        }

        $vInsuranceType = new VehicleInsuranceType([
            'vehicle_insurance_type_ar'      =>$request->vehicle_insurance_type_ar,
            'vehicle_insurance_type_en'      =>$request->vehicle_insurance_type_en,
            'added_by'                          =>Auth::user()->id
        ]);

        try {
            if($vInsuranceType->save()){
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
        if(!Auth::user()->hasPermission('Insurance Types','Update')){
            abort(403);
        }
        $vehicleInsuranceType= VehicleInsuranceType::find($request->id);
        return response()->json($vehicleInsuranceType);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleInsuranceTypeRequest $request)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Update')){
            abort(403);
        }
        $vehicleInsuranceType= VehicleInsuranceType::find($request->vehicleInsuranceType_id);
        $vehicleInsuranceType->vehicle_insurance_type_ar = $request->vehicle_insurance_type_ar;
        $vehicleInsuranceType->vehicle_insurance_type_en = $request->vehicle_insurance_type_en;
        $vehicleInsuranceType->updated_by        = auth()->user()->id;

        try {
            if ($vehicleInsuranceType->save()) {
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
        if(!Auth::user()->hasPermission('Insurance Types','Delete')){
            abort(403);
        }
        $vehicleInsuranceType = VehicleInsuranceType::find($request->id);
        $vehicles = Vehicle::where('vehicle_insurance_type_id', $request->id)->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used vehicle insurance type'),
            ],500);
        }
        if (!$vehicleInsuranceType) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleInsuranceType not Found'),
            ],404);
        }
        try {
            if ($vehicleInsuranceType->delete()) {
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
