<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\TrafficViolation;
use Modules\Vms\Entities\TrafficViolationType;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Modules\Vms\Http\Requests\TrafficViolationsRequest;
use Yajra\DataTables\Facades\DataTables;

class TrafficViolationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Read') && !Auth::user()->hasPermission('Traffic Violations','Create')){
            abort(403);
        }
        $violationTypes = TrafficViolationType::all();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers        = VehicleDriver::all();
        $violations     = TrafficViolation::with(['violationType','vehicle','driver','user'])->get();
        $pageTitle      = __('vms::vehicle.Violations Traffic');
        $lang           = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($violations)
                ->addColumn('tbl_options' , function ($violation){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_violations_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('TrafficViolations.delete',['trafficViolation' =>  $violation->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteViolation">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->editColumn('is_paid', function($violation){
                   // return $lang=='en'?$vModel->tradeMark->vehicle_trademark_en:$vModel->tradeMark->vehicle_trademark_ar;
                   if($violation->is_paid){
                    return'<span class="label label-success font-15 bold">'.__('vms::vehicle.Paied').'</span>';
                   }else{
                    return '<span class="label label-danger font-15 bold">'.__('vms::vehicle.Not Paied').'</span>';
                   }
                })
                ->editColumn('violation_type.violation_type_name_ar', function($violation) use($lang){
                   if($lang=='en'){
                    return $violation->violationType->violation_type_name_en;
                   }else{
                    return $violation->violationType->violation_type_name_ar;
                   }
                })
                ->editColumn('driver.employee_name_ar', function($violation) use($lang){
                    if($lang=='en'){
                     return $violation->driver->employee_name_en;
                    }else{
                     return $violation->driver->employee_name_ar;
                    }
                 })
                 ->editColumn('vehicle.vehicle_plate_char_ar', function($violation) use($lang){
                    if($lang=='en'){
                     return $violation->vehicle->vehicle_plate_char_en;
                    }else{
                     return $violation->vehicle->vehicle_plate_char_ar;
                    }
                 })
                 ->editColumn('vehicle.vehicle_plate_no_ar', function($violation) use($lang){
                    if($lang=='en'){
                     return $violation->vehicle->vehicle_plate_no_en;
                    }else{
                     return $violation->vehicle->vehicle_plate_no_ar;
                    }
                 })
                ->rawColumns(['tbl_options' , 'is_paid' , 'violation_type.violation_type_name_ar' , 'driver.employee_name_ar' , 'vehicle.vehicle_plate_char_ar' , 'vehicle.vehicle_plate_no_ar' ])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::violations.index',compact(['pageTitle','violationTypes','vehicles','drivers','violations', 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(TrafficViolationsRequest $request)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Read') && !Auth::user()->hasPermission('Traffic Violations','Create')){
            abort(403);
        }
        // $request->validate([
        //     'violation_type_id' => 'required|integer|exists:traffic_violation_types,id',
        //     'violation_number'  => 'required|unique:traffic_violations|max:190',
        //     'violation_date'    => 'required|date',
        //     'vehicle_id'        => 'required|integer|exists:vehicles,id',
        //     'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
        //     'violation_value'   => 'required|numeric|min:1',
        //     'is_paid'           => 'boolean',
        //     'violation_notes'   => 'string|nullable'
        // ]);
        try{
            $violation = new TrafficViolation([
                'violation_type_id' => $request->violation_type_id,
                'violation_number'  => $request->violation_number,
                'violation_date'    => $request->violation_date,
                'vehicle_id'        => $request->vehicle_id,
                'driver_id'         => $request->driver_id,
                'violation_value'   => $request->violation_value,
                'is_paid'           => $request->is_paid,
                'violation_notes'   => $request->violation_notes,
                'added_by'          => Auth::user()->id
            ]);
            if($violation->save()){
                //return back()->with('success_msg','تمت عملية إضافة المخالفة بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.Record has been added successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المخالفة'])->withInput($request->input());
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
     * @param int $id
     * @return Response
     */
    public function edit(TrafficViolation $trafficViolation)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Read') && !Auth::user()->hasPermission('Traffic Violations','Create')){
            abort(403);
        }
        $trafficViolation->load('violationType' , 'vehicle' , 'driver' , 'user');
       // $pageTitle      = 'المخالفات المرورية';
        return response()->json($trafficViolation);
        //return view('vms::violations.edit',compact(['pageTitle','violationTypes','vehicles','drivers','trafficViolation']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param TrafficViolation $trafficViolation
     * @return Response
     */
    public function update(TrafficViolationsRequest $request, TrafficViolation $trafficViolation)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Update')){
            abort(403);
        }
        // $request->validate([
        //     'violation_type_id' => 'required|integer|exists:traffic_violation_types,id',
        //     'violation_number'  => [
        //         'required',
        //         'max:190',
        //         Rule::unique('traffic_violations')->ignore($trafficViolation->id),
        //     ],
        //     'violation_date'    => 'required|date',
        //     'vehicle_id'        => 'required|integer|exists:vehicles,id',
        //     'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
        //     'violation_value'   => 'required|numeric|min:1',
        //     'is_paid'           => 'boolean',
        //     'violation_notes'   => 'string|nullable'
        // ]);


        $trafficViolation->violation_type_id    = $request->violation_type_id;
        $trafficViolation->violation_number     = $request->violation_number;
        $trafficViolation->violation_date       = $request->violation_date;
        $trafficViolation->vehicle_id           = $request->vehicle_id;
        $trafficViolation->driver_id            = $request->driver_id;
        $trafficViolation->violation_value      = $request->violation_value;
        $trafficViolation->is_paid              = $request->is_paid;
        $trafficViolation->violation_notes      = $request->violation_notes;
        $trafficViolation->updated_by           = Auth::id();


        try{
            if($trafficViolation->save()){
                //return redirect(url('/vms/TrafficViolations'))->with('success_msg','تمت عملية التعديل بنجاح');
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
     * @param int $id
     * @return Response
     */
    public function destroy(TrafficViolation $trafficViolation)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Delete')){
            abort(403);
        }
        try{
            if($trafficViolation->delete()){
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