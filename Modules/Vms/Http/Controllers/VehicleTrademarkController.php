<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleTrademark;
use Modules\Vms\Http\Requests\VehicleTreadmarkRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleTrademarkController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Read') && !Auth::user()->hasPermission('Vehicles Trademarks','Create')){
            abort(403);
        }
        $vTrademarks     = VehicleTrademark::with('user');
        $pageTitle  = __('vms::vehicle.Vehicles Model');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($vTrademarks)
                ->addColumn('tbl_options' , function ($vTrademark){
                    $vehicles = Vehicle::whereHas('vehicleTrademark', function ($q) use ($vTrademark) {
                        $q->where('vehicle_trademark_id', $vTrademark->id);
                    })->get();
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleTradeMarks_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.
                        (!count(($vehicles)) ?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('VehicleTrademarks.delete',['id' =>  $vTrademark->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleTradeMarks">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>': '')
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vTradeMarks.index',compact(['pageTitle','vTrademarks' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleTreadmarkRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Create')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_trademark_ar'=>'required|unique:vehicle_trademarks|max:190',
        //     'vehicle_trademark_en'=>'required|unique:vehicle_trademarks|max:190'
        // ]);
        try{
            $vTrademark = new VehicleTrademark([
                'vehicle_trademark_ar'  =>$request->vehicle_trademark_ar,
                'vehicle_trademark_en'  =>$request->vehicle_trademark_en,
                'added_by'              =>Auth::user()->id
            ]);

            if($vTrademark->save()){
                //return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
                ],200);
            }else{
               // return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Update')){
            abort(403);
        }
        //$pageTitle = 'تعديل نوع مركبة';
        $vehicleTrademark = VehicleTrademark::find($request->id);
        if(!$vehicleTrademark){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        return response()->json($vehicleTrademark);
        //return view('vms::vTradeMarks.edit',compact(['pageTitle','vehicleTrademark']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleTreadmarkRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Update')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_trademark_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_trademarks')->ignore($vehicleTrademark->id),
        //     ],
        //     'vehicle_trademark_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('vehicle_trademarks')->ignore($vehicleTrademark->id),
        //     ]
        // ]);
        $vehicleTrademark = VehicleTrademark::find($request->id);
        if(!$vehicleTrademark){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        if($vehicleTrademark->models->count()){
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Update This Record",
            ],500);
        }else{
                $vehicleTrademark->vehicle_trademark_ar = $request->vehicle_trademark_ar;
                $vehicleTrademark->vehicle_trademark_en = $request->vehicle_trademark_en;
                $vehicleTrademark->updated_by           = Auth::id();
                try{
                    if($vehicleTrademark->save()){
                        //return redirect('/vms/VehicleTrademarks')->with('success_msg','تمت عملية التعديل بنجاح');
                        return response()->json([
                            'success'   => true,
                            'status'    => 200,
                            'errors'    => [],
                            'message'   =>__('vms::vehicle.Record has been updated successfully'),
                        ],200);
                    }else{
                    // return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
        if(!Auth::user()->hasPermission('Vehicles Trademarks','Delete')){
            abort(403);
        }
         $vehicleTrademark = VehicleTrademark::find($request->id);
        $vehicles = Vehicle::whereHas('vehicleTrademark', function ($q) use ($request) {
            $q->where('vehicle_trademark_id', $request->id);
        })->get();

        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('Can not delete used vehicle TradeMark'),
            ],404);
        }
        if(!$vehicleTrademark){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   =>  __('vms::vehicle.This Record Not Found'),
            ],404);
        }
        if($vehicleTrademark->models->count()){
            return response()->json([
                'success'   => true,
                'status'    => 500,
                'message'   => "You Can not Delete This Record",
            ],500);
        }else{

            try{
                if($vehicleTrademark->delete()){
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
