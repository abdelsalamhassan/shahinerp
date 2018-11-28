<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class VehicleInsuranceCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vInsuranceCompanies        = VehicleInsuranceCompany::all();
        $pageTitle      = 'الوان المركبات';
        return view('vms::vInsuranceCompanies.index',compact(['pageTitle','vInsuranceCompanies']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_insurance_company_ar'      =>'required|unique:vehicle_insurance_companies|max:255',
            'vehicle_insurance_company_en'      =>'required|unique:vehicle_insurance_companies|max:255'
        ]);

        $vInsuranceCompany = new VehicleInsuranceCompany([
            'vehicle_insurance_company_ar'      =>$request->vehicle_insurance_company_ar,
            'vehicle_insurance_company_en'      =>$request->vehicle_insurance_company_en,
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
    public function edit(VehicleInsuranceCompany $vehicleInsuranceCompany)
    {
        $pageTitle = 'تعديل لون مركبة';
        return view('vms::vInsuranceCompanies.edit',compact(['pageTitle','vehicleInsuranceCompany']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleInsuranceCompany $vehicleInsuranceCompany)
    {
        $request->validate([
            'vehicle_insurance_company_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_insurance_companies')->ignore($vehicleInsuranceCompany->id),
            ],
            'vehicle_insurance_company_en' => [
                'required',
                'max:255',
                Rule::unique('vehicle_insurance_companies')->ignore($vehicleInsuranceCompany->id),
            ]
        ]);
        $vehicleInsuranceCompany->vehicle_insurance_company_ar = $request->vehicle_insurance_company_ar;
        $vehicleInsuranceCompany->vehicle_insurance_company_en = $request->vehicle_insurance_company_en;


        if($vehicleInsuranceCompany->save()){
            return redirect('vms/VehicleInsuranceCompanies')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleInsuranceCompany $vehicleInsuranceCompany)
    {
        if($vehicleInsuranceCompany->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
