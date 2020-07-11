<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleInsuranceType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleInsuranceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Insurance Types','Read') && !Auth::user()->hasPermission('Insurance Types','Create')){
            abort(403);
        }
        $vInsuranceTypes        = VehicleInsuranceType::all();
        $pageTitle      = 'انواع التأمين';
        return view('vms::vInsuranceTypes.index',compact(['pageTitle','vInsuranceTypes']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_insurance_type_ar'      =>'required|unique:vehicle_insurance_types|max:190',
            'vehicle_insurance_type_en'      =>'required|unique:vehicle_insurance_types|max:190'
        ]);

        $vInsuranceCompany = new VehicleInsuranceType([
            'vehicle_insurance_type_ar'      =>$request->vehicle_insurance_type_ar,
            'vehicle_insurance_type_en'      =>$request->vehicle_insurance_type_en,
            'added_by'                          =>Auth::user()->id
        ]);

        if($vInsuranceCompany->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleInsuranceType $vehicleInsuranceType)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل نوع تأمين';
        return view('vms::vInsuranceTypes.edit',compact(['pageTitle','vehicleInsuranceType']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleInsuranceType $vehicleInsuranceType)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_insurance_type_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_types')->ignore($vehicleInsuranceType->id),
            ],
            'vehicle_insurance_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_types')->ignore($vehicleInsuranceType->id),
            ]
        ]);
        $vehicleInsuranceType->vehicle_insurance_type_ar = $request->vehicle_insurance_type_ar;
        $vehicleInsuranceType->vehicle_insurance_type_en = $request->vehicle_insurance_type_en;


        if($vehicleInsuranceType->save()){
            return redirect(config('app.url').'/vms/VehicleInsuranceTypes')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleInsuranceType $vehicleInsuranceType)
    {
        if(!Auth::user()->hasPermission('Insurance Types','Delete')){
            abort(403);
        }
        if($vehicleInsuranceType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
