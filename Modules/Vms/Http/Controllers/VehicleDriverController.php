<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\VehicleDeiversRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleDriverController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Read') && !Auth::user()->hasPermission('Vehicles Drivers','Create')){
            abort(403);
        }
        $vDrivers   = VehicleDriver::with('user');
        $pageTitle  = __('vms::vehicle.Vehicles Drivers');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($vDrivers)
                ->addColumn('tbl_options' , function ($vDriver){
                    $vehicles = Vehicle::where('vehicle_driver_id', $vDriver->id)->get();

                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleDrivers_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count($vehicles)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleDrivers.delete',['id' =>  $vDriver->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleDrivers">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>':'')
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vDrivers.index',compact(['pageTitle','vDrivers' ,'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleDeiversRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Create')){
            abort(403);
        }
        // $request->validate([
        //     'employee_id'               =>'required|numeric|digits_between:1,20|unique:vehicle_drivers',
        //     'employee_name_ar'          =>'required|string|max:190',
        //     'employee_name_en'          =>'required|string|max:190',
        //     'employee_identity'         =>'numeric|nullable|digits:10|unique:vehicle_drivers',
        //     'employee_mobile_number'    =>'numeric|nullable|digits:10|unique:vehicle_drivers'
        // ]);
        try{
            $vDriver = new VehicleDriver([
                'employee_id'               =>$request->employee_id,
                'employee_name_ar'          =>$request->employee_name_ar,
                'employee_name_en'          =>$request->employee_name_en,
                'employee_identity'         =>$request->employee_identity,
                'employee_mobile_number'    =>$request->employee_mobile_number,
                'added_by'                  =>Auth::user()->id
            ]);

            if($vDriver->save()){
               // return back()->with('success_msg','تمت عملية الإضافة بنجاح');
               return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('vms::vehicle.Record has been added successfully'),
            ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
                return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Adding has been failed'),
            ],500);
        }

    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Update')){
            abort(403);
        }
        $vehicleDriver = VehicleDriver::find($request->id);
        if(!$vehicleDriver){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
       // $pageTitle = 'تعديل سائق المركبة';
       // return view('vms::vDrivers.edit',compact(['pageTitle','vehicleDriver']));
        return response()->json($vehicleDriver);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleDeiversRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Update')){
            abort(403);
        }
        $vehicleDriver = VehicleDriver::find($request->id);
        if(!$vehicleDriver)
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        // $request->validate([
        //     'employee_id' => [
        //         'required',
        //         'numeric',
        //         'digits_between:1,20',
        //         Rule::unique('vehicle_drivers')->ignore($vehicleDriver->id),
        //     ],
        //     'employee_name_ar'          =>'required|string|max:190',
        //     'employee_name_en'          =>'required|string|max:190',
        //     'employee_identity' => [
        //         'numeric',
        //         'nullable',
        //         'digits:10',
        //         Rule::unique('vehicle_drivers')->ignore($vehicleDriver->id)
        //     ],
        //     'employee_mobile_number' => [
        //         'numeric',
        //         'nullable',
        //         'digits:10',
        //         Rule::unique('vehicle_drivers')->ignore($vehicleDriver->id)
        //     ]
        // ]);
        $vehicleDriver->employee_id             = $request->employee_id;
        $vehicleDriver->employee_name_ar        = $request->employee_name_ar;
        $vehicleDriver->employee_name_en        = $request->employee_name_en;
        $vehicleDriver->employee_identity       = $request->employee_identity;
        $vehicleDriver->employee_mobile_number  = $request->employee_mobile_number;
        $vehicleDriver->updated_by              = Auth::id();
        try{
            if($vehicleDriver->save()){
               // return redirect(url('/vms/VehicleDrivers'))->with('success_msg','تمت عملية التعديل بنجاح');
               return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   =>__('vms::vehicle.Record has been updated successfully'),
            ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   => __('vms::vehicle.Updating has been failed'),
                   ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('vms::vehicle.Updating has been failed'),
            ],500);
        }

    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Delete')){
            abort(403);
        }
        $vehicleDriver = VehicleDriver::find($request->id);
        $vehicles = Vehicle::where('vehicle_driver_id', $request->id)->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('Can not delete used vehicle driver'),
            ],404);
        }
        if(!$vehicleDriver){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>__('vms::vehicle.Record has been updated successfully'),
            ],404);
        }
        try{
            if($vehicleDriver->delete()){
                //return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been deleted successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }

    }
}
