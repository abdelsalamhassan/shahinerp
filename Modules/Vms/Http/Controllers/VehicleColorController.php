<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleColor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\UpdateVehicleColorRequest;
use Modules\Vms\Http\Requests\VehicleColorRequest;
use Yajra\DataTables\Facades\DataTables;
use function substr;

class VehicleColorController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Read') && !Auth::user()->hasPermission('Vehicles Colors','Create')){
            abort(403);
        }
        $pageTitle= __('vms::vehicle.vehicles_colors');
        $vColors        = VehicleColor::with('user')->orderBy('vehicle_color_hex','asc');
        if($request->ajax()){
            return DataTables::of($vColors)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_color_id', $row->id)->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleColor_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count($vehicles)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleColor.destroy', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>' : '');
                })
                ->rawColumns(['options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vColors.index',compact('pageTitle','vColors'));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleColorRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Create')){
            abort(403);
        }

        $vColor = new VehicleColor([
            'vehicle_color_ar'      =>$request->vehicle_color_ar,
            'vehicle_color_en'      =>$request->vehicle_color_en,
            'vehicle_color_hex'      =>$request->vehicle_color_hex,
            'added_by'              =>Auth::user()->id
        ]);
        try {
            if($vColor->save()){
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
        if(!Auth::user()->hasPermission('Vehicles Colors','Update')){
            abort(403);
        }

        $vehicleColor= VehicleColor::find($request->id);
        return response()->json($vehicleColor);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleColorRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Colors','Update')){
            abort(403);
        }
        $vehicleColor= VehicleColor::find($request->vehicleColor_id);

        $vehicleColor->vehicle_color_ar  = $request->vehicle_color_ar;
        $vehicleColor->vehicle_color_en  = $request->vehicle_color_en;
        $vehicleColor->vehicle_color_hex = $request->vehicle_color_hex;
        $vehicleColor->updated_by        = auth()->user()->id;
            try {
                if ($vehicleColor->save()) {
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
        if(!Auth::user()->hasPermission('Vehicles Colors','Delete')){
            abort(403);
        }
        $vehicleColor = VehicleColor::find($request->id);
        $vehicles = Vehicle::where('vehicle_color_id', $request->id)->get();
        if (!$vehicleColor) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleColor not Found'),
            ],404);
        }
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('vms::vehicle.can_not_delete_used_vehicleColor'),
            ],500);
        }
        else{
            try {
                if ($vehicleColor->delete()) {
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
}
