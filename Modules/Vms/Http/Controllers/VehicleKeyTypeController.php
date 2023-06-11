<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleKeyType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\VehicleKeyTypesRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleKeyTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Keys Types','Read') && !Auth::user()->hasPermission('Keys Types','Create')){
            abort(403);
        }
        $vehicleKeyTypes  = VehicleKeyType::with('user');
        $lang      = app()->getLocale();
        $pageTitle  = 'أنواع مفاتيح المركبات';
        if(request()->ajax()){
            return DataTables::of($vehicleKeyTypes)
                ->addColumn('tbl_options' , function ($vehicleKeyType){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleKeysTypes_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleKeyTypes.delete',['id' =>  $vehicleKeyType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleKeysTypes">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('vms::vKeyTypes.index',compact(['pageTitle','vehicleKeyTypes' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleKeyTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Keys Types','Create')){
            abort(403);
        }
        // $request->validate([
        //     'key_type_ar'      =>'required|unique:vehicle_key_types|max:190',
        //     'key_type_en'      =>'required|unique:vehicle_key_types|max:190'
        // ]);
       try{
        $vKeyType = new VehicleKeyType([
            'key_type_ar'   =>$request->key_type_ar,
            'key_type_en'   =>$request->key_type_en,
            'added_by'      =>Auth::user()->id
        ]);

        if($vKeyType->save()){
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
        if(!Auth::user()->hasPermission('Keys Types','Update')){
            abort(403);
        }
        //$pageTitle = 'تعديل تصنيف المركبة';
        $VehicleKeyType = VehicleKeyType::find($request->id);
        if(!$VehicleKeyType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => "This Record Not Found",
            ],404);
        }
        return response()->json($VehicleKeyType);
       // return view('vms::vKeyTypes.edit',compact(['pageTitle','VehicleKeyType']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleKeyTypesRequest $request)
    {
        if(!Auth::user()->hasPermission('Keys Types','Update')){
            abort(403);
        }
        // $request->validate([
        //     'key_type_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_key_types')->ignore($VehicleKeyType->id),
        //     ],
        //     'key_type_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_key_types')->ignore($VehicleKeyType->id),
        //     ]
        // ]);
        $VehicleKeyType = VehicleKeyType::find($request->id);
        if(!$VehicleKeyType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => "This Record Not Found",
            ],404);
        }
        $VehicleKeyType->key_type_ar = $request->key_type_ar;
        $VehicleKeyType->key_type_en = $request->key_type_en;
        $VehicleKeyType->updated_by  = Auth::id();
      
        try{
            if($VehicleKeyType->save()){
               // return redirect(url('/vms/VehicleKeyTypes'))->with('success_msg','تمت عملية التعديل بنجاح');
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
        if(!Auth::user()->hasPermission('Keys Types','Delete')){
            abort(403);
        }
        $VehicleKeyType = VehicleKeyType::find($request->id);
        if(!$VehicleKeyType){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => "This Record Not Found",
            ],404);
        }
        try{
            if($VehicleKeyType->delete()){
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