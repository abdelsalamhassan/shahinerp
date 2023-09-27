<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleType;
use Modules\Vms\Entities\VehicleClassification;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\VehicleTypesRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Types','Read') && !Auth::user()->hasPermission('Vehicles Types','Create')){
            abort(403);
        }
        $vTypes     = VehicleType::with('vehicleClassification' , 'user')->get();
        $vClasses   = VehicleClassification::all();
        $pageTitle  =__('vms::vehicle.Vehicle Types');
        $lang      = app()->getLocale();

        if(request()->ajax()){
            return DataTables::of($vTypes)
                ->addColumn('tbl_options' , function ($vType){
                    $vehicles = Vehicle::whereHas('vehicleType', function ($q) use ($vType) {
                        $q->where('vehicle_type_id', $vType->id);
                    })->get();
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleTypes_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count(($vehicles)) ?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleTypes.delete',['id' =>  $vType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleTypes">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>': '')
                        ;
                })
                ->addColumn('vehicle_profile_pic', function ($vType) {
                    return !is_null($vType->vehicle_profile_pic) ? '<img src= "'.url(Storage::url($vType->vehicle_profile_pic)).'" class="preview-xs" alt="Vehicle Profile" />': '--';
                })
                ->editColumn('vehicle_classification.vehicle_classification_ar', function($vType)use($lang){
                    return $lang=='en'?$vType->vehicleClassification->vehicle_classification_en:$vType->vehicleClassification->vehicle_classification_ar;
                })
                ->rawColumns(['tbl_options','vehicle_profile_pic'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vTypes.index',compact(['pageTitle','vTypes','vClasses' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Types','Create')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
        //     'vehicle_type_ar'           => 'required|unique:vehicle_types|max:190',
        //     'vehicle_type_en'           => 'required|unique:vehicle_types|max:190',
        //     'vehicle_profile_pic'       => 'sometimes|file|image|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:20480'
        // ]);
        try{
            $vType = new VehicleType([
                'vehicle_classification_id' => $request->vehicle_classification_id,
                'vehicle_type_ar'           => $request->vehicle_type_ar,
                'vehicle_type_en'           => $request->vehicle_type_en,
                'added_by'                  => Auth::user()->id
            ]);
            if($request->hasFile('vehicle_profile_pic')){
                $filePath = $request->file('vehicle_profile_pic')->store('public/vehicle_profile');
                if($filePath){
                    $vType->vehicle_profile_pic = $filePath;
                }
            }
            if($vType->save()){
                //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                 return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.Adding has been failed'),
                ],500);
            }
            //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        if(!Auth::user()->hasPermission('Vehicles Types','Update')){
            abort(403);
        }
       // $pageTitle = 'تعديل نوع مركبة';
       $vehicleType = VehicleType::find($request->id);
       if(!$vehicleType){
        return response()->json([
            'success'   => false,
            'status'    => 404,
            'message'   =>  __('vms::vehicle.This Record Not Found'),
        ],404);
       }
       $vehicleType->vehicle_profile_pic = $vehicleType->vehicle_profile_pic?url(Storage::url($vehicleType->vehicle_profile_pic)):null;
       //$vClasses   = VehicleClassification::all();
        //return view('vms::vTypes.edit',compact(['pageTitle','vehicleType','vClasses']));
        return response()->json($vehicleType);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Types','Update')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
        //     'vehicle_type_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_types')->ignore($vehicleType->id),
        //     ],
        //     'vehicle_type_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_types')->ignore($vehicleType->id),
        //     ],
        //    ' vehicle_profile_pic'   => 'sometimes|file|image|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:20480'
        //]);
        $vehicleType = VehicleType::find($request->vehicleTypesId);
        if(!$vehicleType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        $vehicleType->vehicle_classification_id = $request->vehicle_classification_id;
        $vehicleType->vehicle_type_ar           = $request->vehicle_type_ar;
        $vehicleType->vehicle_type_en           = $request->vehicle_type_en;
        $vehicleType->updated_by                = Auth::id();

        if($request->hasFile('vehicle_profile_pic')){
            $filePath = $request->file('vehicle_profile_pic')->store('public/vehicle_profile');
            if($filePath){
                $vehicleType->vehicle_profile_pic = $filePath;
            }
        }
        try{
            if($vehicleType->save()){
                //return redirect('/vms/VehicleTypes')->with('success_msg','تمت عملية التعديل بنجاح');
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Types','Delete')){
            abort(403);
        }
        $vehicleType = VehicleType::find($request->id);
        $vehicles = Vehicle::whereHas('vehicleType', function ($q) use ($request) {
            $q->where('vehicle_type_id', $request->id);
        })->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('Can not delete used vehicle type'),
            ],404);
        }
        try{
            if(!$vehicleType){
                return response()->json([
                    'success'   => false,
                    'status'    => 404,
                    'message'   =>  __('vms::vehicle.This Record Not Found'),
                ],404);
            }
            if($vehicleType->delete()){
                //return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   =>__('vms::vehicle.Record has been updated successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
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
}
