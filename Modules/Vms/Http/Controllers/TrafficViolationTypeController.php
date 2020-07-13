<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\TrafficViolationType;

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
        $violationTypes = TrafficViolationType::all();
        $pageTitle      = 'أنواع المخالفات المرورية';
        return view('vms::violationTypes.index',compact(['pageTitle','violationTypes']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Violations Types','Create')){
            abort(403);
        }
        $request->validate([
            'violation_type_name_ar' =>'required|unique:traffic_violation_types|max:190',
            'violation_type_name_en' =>'required|unique:traffic_violation_types|max:190'
        ]);

        $violationType = new TrafficViolationType([
            'violation_type_name_ar' =>$request->violation_type_name_ar,
            'violation_type_name_en' =>$request->violation_type_name_en,
            'added_by'               =>Auth::user()->id
        ]);

        if($violationType->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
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
        $pageTitle = 'تعديل نوع مخالفة مرورية';
        return view('vms::violationTypes.edit',compact(['pageTitle','trafficViolationType']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, TrafficViolationType $trafficViolationType)
    {
        if(!Auth::user()->hasPermission('Violations Types','Update')){
            abort(403);
        }
        $request->validate([
            'violation_type_name_ar' => [
                'required',
                'max:190',
                Rule::unique('traffic_violation_types')->ignore($trafficViolationType->id),
            ],
            'violation_type_name_en' => [
                'required',
                'max:190',
                Rule::unique('traffic_violation_types')->ignore($trafficViolationType->id),
            ]
        ]);
        $trafficViolationType->violation_type_name_ar = $request->violation_type_name_ar;
        $trafficViolationType->violation_type_name_en = $request->violation_type_name_en;


        if($trafficViolationType->save()){
            return redirect(config('app.url').'/vms/TrafficViolationTypes')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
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
        if($trafficViolationType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
