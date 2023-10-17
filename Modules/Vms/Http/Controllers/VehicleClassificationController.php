<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleClassification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\VehicleType;
use Modules\Vms\Http\Requests\VehicleClassificationRequest;
use Yajra\DataTables\Facades\DataTables;

class VehicleClassificationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Read') && !Auth::user()->hasPermission('Vehicles Classifications','Create')){
            abort(403);
        }
        $vClassifications        = VehicleClassification::with('user');
        $pageTitle               = __('vms::vehicle.Vehicles Classification');
        $lang      = app()->getLocale();

        if(request()->ajax()){
            return DataTables::of($vClassifications)
                ->addColumn('tbl_options' , function ($vClassification){
                    $vehicleTypes= VehicleType::where('vehicle_classification_id',$vClassification->id)->get();

                    return
                        '<button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleClassifications_btn">
                            <i class="fa fa-pencil"></i>
                           </button>
                        '
                        .
                        (!count($vehicleTypes)?
                        '
                         <form class="inline-block frm_del_vClassification"   method="post"
                               action="' . route('VehicleClassifications.destroy', ['id' => $vClassification->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') .
                        '<button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteVehicleClassifications">
                          <i class="fa fa-trash"></i>
                          </button>
                          </form>' : '');
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vClassifications.index',compact(['pageTitle','vClassifications' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleClassificationRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Create')){
            abort(403);
        }
        // $request->validate([
        //     'vehicle_classification_ar'      =>'required|unique:vehicle_classifications|max:190',
        //     'vehicle_classification_en'      =>'required|unique:vehicle_classifications|max:190'
        // ]);
        try{
            $vClassification = new VehicleClassification([
                'vehicle_classification_ar'      =>$request->vehicle_classification_ar,
                'vehicle_classification_en'      =>$request->vehicle_classification_en,
                'added_by'                       =>Auth::user()->id
            ]);
    
            if($vClassification->save()){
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
        if(!Auth::user()->hasPermission('Vehicles Classifications','Update')){
            abort(403);
        }
       $vClassification = VehicleClassification::find($request->id);
       if(!$vClassification){
        return response()->json([
            'success'   => false,
            'status'    => 404,
            'message'   =>  __('vms::vehicle.This Record Not Found'),
        ],404);
       }
       return response()->json($vClassification);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(VehicleClassificationRequest $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Update')){
            abort(403);
        }
        $vehicleClassification = VehicleClassification::find($request->id);
        if(!$vehicleClassification){
        return response()->json([
            'success'   => false,
            'status'    => 404,
            'message'   =>  __('vms::vehicle.This Record Not Found'),
        ],404);
       }
//       if($vehicleClassification->vehicleTypes->count()){
//        return response()->json([
//            'success'   => true,
//            'status'    => 500,
//            'message'   => "You Can not Update This Record",
//        ],500);
//        }else{
            $vehicleClassification->vehicle_classification_ar = $request->vehicle_classification_ar;
            $vehicleClassification->vehicle_classification_en = $request->vehicle_classification_en;
            $vehicleClassification->updated_by                 = Auth::id();
            try{
                if($vehicleClassification->save()){
                    //return redirect(url('/vms/VehicleClassifications'))->with('success_msg','تمت عملية التعديل بنجاح');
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
     //  }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Delete')){
            abort(403);
        }
        $vehicleClassification = VehicleClassification::find($request->id);
       // $vehicleTypes= VehicleType::where('vehicle_classification_id',$request->id)->get();

        if(!$vehicleClassification){
        return response()->json([
            'success'   => false,
            'status'    => 404,
            'message'   => "This Record Not Found",
        ],404);
       }
       if($vehicleClassification->vehicleTypes->count()){
        return response()->json([
            'success'   => true,
            'status'    => 500,
            'message'   => "You Can not Delete This Record",                
        ],500);
        }else{
            try{
                if($vehicleClassification->delete()){
                    //return back()->with('success_msg','تمت عملية الحذف بنجاح');
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'message'   => __('vms::vehicle.Record has been deleted successfully'),
                    ],200);
                } else{
                // return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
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