<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleAccessory;
use Modules\Vms\Entities\VehicleAccessoryType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\VehicleAccessoryTypesRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleAccessoryTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Accessories Types','Read') && !Auth::user()->hasPermission('Accessories Types','Create')){
            abort(403);
        }
        $vehicleAccessoryTypes  = VehicleAccessoryType::with('user');
        $pageTitle  = __('vms::vehicle.Vehicles Accessories Types');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($vehicleAccessoryTypes)
                ->addColumn('tbl_options' , function ($vehicleAccessoryType){
                    $accessories = VehicleAccessory::where('accessory_type_id', $vehicleAccessoryType->id)->get();
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleAccessoriesTypes_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count($accessories)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleAccessoryTypes.delete',['id' =>  $vehicleAccessoryType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleAccessoriesTypes">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>':'')
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vAccessoryTypes.index',compact(['pageTitle','vehicleAccessoryTypes' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleAccessoryTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Create')){
            abort(403);
        }
        // $request->validate([
        //     'accessory_type_ar'      =>'required|unique:vehicle_accessory_types|max:190',
        //     'accessory_type_en'      =>'required|unique:vehicle_accessory_types|max:190'
        // ]);
        try{
            $vAccessoryType = new VehicleAccessoryType([
                'accessory_type_ar'   =>$request->accessory_type_ar,
                'accessory_type_en'   =>$request->accessory_type_en,
                'added_by'      =>Auth::user()->id
            ]);

            if($vAccessoryType->save()){
                //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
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
                'message'   =>  __('vms::vehicle.Adding has been failed'),
            ],500);
        }

    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Request $request)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Update')){
            abort(403);
        }
        $vehicleAccessoryType = VehicleAccessoryType::find($request->id);
        //$pageTitle = 'تعديل ملحق المركبة';
        if(!$vehicleAccessoryType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        //return view('vms::vAccessoryTypes.edit',compact(['pageTitle','vehicleAccessoryType']));
        return response()->json($vehicleAccessoryType);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleAccessoryTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Update')){
            abort(403);
        }
        // $request->validate([
        //     'accessory_type_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_accessory_types')->ignore($vehicleAccessoryType->id),
        //     ],
        //     'accessory_type_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_accessory_types')->ignore($vehicleAccessoryType->id),
        //     ]
        // ]);
        $vehicleAccessoryType = VehicleAccessoryType::find($request->id);
        if(!$vehicleAccessoryType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        $vehicleAccessoryType->accessory_type_ar = $request->accessory_type_ar;
        $vehicleAccessoryType->accessory_type_en = $request->accessory_type_en;
        $vehicleAccessoryType->updated_by        = Auth::id();

        try{
            if($vehicleAccessoryType->save()){
                //return redirect(url('/vms/VehicleAccessoryTypes'))->with('success_msg','تمت عملية التعديل بنجاح');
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
        if(!Auth::user()->hasPermission('Accessories Types','Delete')){
            abort(403);
        }

        $vehicleAccessoryType = VehicleAccessoryType::find($request->id);
        $accessories = VehicleAccessory::where('accessory_type_id', $vehicleAccessoryType->id)->get();
        if (count($accessories))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('Can not delete used accessory type'),
            ],404);
        }
        if(!$vehicleAccessoryType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        try{
            if($vehicleAccessoryType->delete()){
                //return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   => __('vms::vehicle.Record has been deleted successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                 return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  __('vms::vehicle.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.The deletion has been failed'),
            ],500);
        }

    }
}
