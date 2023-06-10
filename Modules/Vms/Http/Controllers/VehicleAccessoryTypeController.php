<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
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
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Accessories Types','Read') && !Auth::user()->hasPermission('Accessories Types','Create')){
            abort(403);
        }
        $vehicleAccessoryTypes  = VehicleAccessoryType::with('user');
        $pageTitle  = 'أنواع ملحقات المركبات';
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($vehicleAccessoryTypes)
                ->addColumn('tbl_options' , function ($vehicleAccessoryType){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleAccessoriesTypes_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleAccessoryTypes.delete',['id' =>  $vehicleAccessoryType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleAccessoriesTypes">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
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
                    'message'   => 'تمت عملية الإضافة بنجاح',
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => "فشلت عملية الإضافة"
                    ],500);
                }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => 'Adding has been failed',// __('production::production.Adding has been failed'),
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
                'message'   => "This Record Not Found",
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
                'message'   => "This Record Not Found",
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
                    'message'   => "تمت عملية التعديل بنجاح",
                ],200);
            }else{
               //return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
               return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   => "فشلت عملية التعديل"
               ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   =>'Updating has been failed',// __('production::production.Adding has been failed'),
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
        if(!$vehicleAccessoryType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => "This Record Not Found",
            ],404);
        }
        try{
            if($vehicleAccessoryType->delete()){
                //return back()->with('success_msg','تمت عملية الحذف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  'Record has been deleted successfully'//__('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
                 return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => 'The deletion has been failed',//__('production::production.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => 'Deleting Record has been failed',// __('production::production.Adding has been failed'),
            ],500);
        }
        
    }
}