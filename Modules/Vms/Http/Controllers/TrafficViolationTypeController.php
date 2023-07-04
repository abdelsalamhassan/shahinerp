<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\TrafficViolationType;
use Modules\Vms\Http\Requests\TrafficViolationTypeRequest;
use Yajra\DataTables\Facades\DataTables;

class TrafficViolationTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Violations Types','Read') && !Auth::user()->hasPermission('Violations Types','Create')){
            abort(403);
        }
        $violationTypes = TrafficViolationType::with('user');
        $pageTitle      = __('vms::vehicle.Violations Types');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($violationTypes)
                ->addColumn('tbl_options' , function ($violationType){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_violationType_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('TrafficViolationTypes.delete',['trafficViolationType' =>  $violationType->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteViolationType">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::violationTypes.index',compact(['pageTitle','violationTypes' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(TrafficViolationTypeRequest $request)
    {
        if(!Auth::user()->hasPermission('Violations Types','Create')){
            abort(403);
        }
        // $request->validate([
        //     'violation_type_name_ar' =>'required|unique:traffic_violation_types|max:190',
        //     'violation_type_name_en' =>'required|unique:traffic_violation_types|max:190'
        // ]);
        try{
            $violationType = new TrafficViolationType([
                'violation_type_name_ar' =>$request->violation_type_name_ar,
                'violation_type_name_en' =>$request->violation_type_name_en,
                'added_by'               =>Auth::user()->id
            ]);
    
            if($violationType->save()){
               // return back()->with('success_msg','تمت عملية الإضافة بنجاح');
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
     * @param int $id
     * @return Response
     */
    public function edit(TrafficViolationType $trafficViolationType)
    {
        if(!Auth::user()->hasPermission('Violations Types','Update')){
            abort(403);
        }
       // $pageTitle = 'تعديل نوع مخالفة مرورية';
       return response()->json($trafficViolationType);
        //return view('vms::violationTypes.edit',compact(['pageTitle','trafficViolationType']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(TrafficViolationTypeRequest $request, TrafficViolationType $trafficViolationType)
    {
        if(!Auth::user()->hasPermission('Violations Types','Update')){
            abort(403);
        }
        // $request->validate([
        //     'violation_type_name_ar' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('traffic_violation_types')->ignore($trafficViolationType->id),
        //     ],
        //     'violation_type_name_en' => [
        //         'required',
        //         'max:190',
        //         Rule::unique('traffic_violation_types')->ignore($trafficViolationType->id),
        //     ]
        // ]);
        $trafficViolationType->violation_type_name_ar = $request->violation_type_name_ar;
        $trafficViolationType->violation_type_name_en = $request->violation_type_name_en;
        $trafficViolationType->updated_by             = Auth::id();
        try{
            if($trafficViolationType->save()){
                //return redirect(url('/vms/TrafficViolationTypes'))->with('success_msg','تمت عملية التعديل بنجاح');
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
    public function destroy(TrafficViolationType $trafficViolationType)
    {
        if(!Auth::user()->hasPermission('Violations Types','Delete')){
            abort(403);
        }
        try{
            if($trafficViolationType->delete()){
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