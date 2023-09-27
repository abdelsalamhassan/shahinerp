<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleModel;
use Modules\Vms\Entities\VehicleTrademark;
use Modules\Vms\Entities\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Http\Requests\VehicleModelsRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleModelController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Read') && !Auth::user()->hasPermission('Vehicles Models','Create')){
            abort(403);
        }
        $vModels        = VehicleModel::with('user' ,'tradeMark');
        $pageTitle      = __('vms::vehicle.Vehicles Model') ;
        $vTrademarks    = VehicleTrademark::all();
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($vModels)
                ->addColumn('tbl_options' , function ($vModel){
                    $vehicles = Vehicle::whereHas('vehicleTrademark', function ($q) use ($vModel) {
                        $q->where('vehicle_model_id', $vModel->id);
                    })->get();
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleModels_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count(($vehicles)) ?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleModels.delete',['id' =>  $vModel->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleTradeMarks">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>': '')
                        ;
                })
                ->editColumn('trade_mark.vehicle_trademark_ar', function($vModel)use($lang){
                    return $lang=='en'?$vModel->tradeMark->vehicle_trademark_en:$vModel->tradeMark->vehicle_trademark_ar;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vModels.index',compact(['pageTitle','vModels','vTrademarks' , 'lang']));
   }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleModelsRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Create')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_trademark_id'  =>'required|integer|exists:vehicle_trademarks,id',
        //     'vehicle_model_ar'      =>'required|max:190',//unique:vehicle_models|
        //     'vehicle_model_en'      =>'required|max:190'//unique:vehicle_models|
        // ]);
        $item_exists = VehicleModel::where([
            ['vehicle_trademark_id','=',$request->vehicle_trademark_id],
            ['vehicle_model_ar','=',$request->vehicle_model_ar],
            ['vehicle_model_en' ,'=',$request->vehicle_model_en]
        ])->get();


        if(count($item_exists)){
            //return back()->withErrors(['error_msg'=>'بيانات طراز المركبة تم إدخالها سابقا'])->withInput($request->input());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => __('vms::vehicle.Vehicle Model Data Has Been Previously Entered'),
            ],500);
        }
        try{
            $vModel = new VehicleModel([
                'vehicle_trademark_id'  =>$request->vehicle_trademark_id,
                'vehicle_model_ar'      =>$request->vehicle_model_ar,
                'vehicle_model_en'      =>$request->vehicle_model_en,
                'added_by'              =>Auth::user()->id
            ]);

            if($vModel->save()){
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
        if(!Auth::user()->hasPermission('Vehicles Models','Update')){
            abort(403);
        }
      //  $pageTitle   = 'تعديل طراز مركبة';
       // $vTrademarks = VehicleTrademark::all();
        $vTrademarks = VehicleModel::find($request->id);
        if(!$vTrademarks){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        //return view('vms::vModels.edit',compact(['pageTitle','vehicleModel','vTrademarks']));
        return response()->json($vTrademarks);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleModelsRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Update')){
            abort(403);
        }
//         $request->validate([
//             'vehicle_trademark_id'  =>'required|integer|exists:vehicle_trademarks,id',
//             'vehicle_model_ar'      => [
//                 'required',
//                 'max:190',
// //                Rule::unique('vehicle_models')->ignore($vehicleModel->id),
//             ],
//             'vehicle_model_en'      => [
//                 'required',
//                 'max:190',
// //                Rule::unique('vehicle_models')->ignore($vehicleModel->id),
//             ]
//         ]);
        $vehicleModel = VehicleModel::find($request->id);
        if(!$vehicleModel){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        $item_exists = VehicleModel::where([
            ['id','!=',$vehicleModel->id],
            ['vehicle_trademark_id','=',$request->vehicle_trademark_id],
            ['vehicle_model_ar','=',$request->vehicle_model_ar]
        ])->get();
        if(count($item_exists)){
           // return back()->withErrors(['error_msg'=>'بيانات طراز المركبة تم إدخالها سابقا'])->withInput($request->input());
           return response()->json([
            'success'   => false,
            'status'    => 500,
            'message'   => __('vms::vehicle.Vehicle Model Data Has Been Previously Entered'),
        ],500);
        }
        if($vehicleModel->vehicles->count()){
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Update This Record",
            ],500);
        }else{

                $vehicleModel->vehicle_trademark_id = $request->vehicle_trademark_id;
                $vehicleModel->vehicle_model_ar     = $request->vehicle_model_ar;
                $vehicleModel->vehicle_model_en     = $request->vehicle_model_en;
                $vehicleModel->updated_by           = Auth::id();
                try{
                    if($vehicleModel->save()){
                        //return redirect(url('/vms/VehicleModels'))->with('success_msg','تمت عملية التعديل بنجاح');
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

    }

    /**
     * Remove the specified resource from storage.
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Models','Delete')){
            abort(403);
        }
        $vModel = VehicleModel::find($request->id);
        $vehicles = Vehicle::whereHas('vehicleTrademark', function ($q) use ($request) {
            $q->where('vehicle_model_id', $request->id);
        })->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('Can not delete used vehicle model'),
            ],404);
        }
        if(!$vModel){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        if($vModel->vehicles->count()){
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Delete This Record",
            ],500);
        }else{
            try{
                if($vModel->delete()){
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
}
