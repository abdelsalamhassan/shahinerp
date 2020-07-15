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
        if(!Auth::user()->hasPermission('Insurance Companies','Read') && !Auth::user()->hasPermission('Insurance Companies','Create')){
            abort(403);
        }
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
        if(!Auth::user()->hasPermission('Insurance Companies','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_insurance_company_ar'      =>'required|unique:vehicle_insurance_companies|max:190',
            'vehicle_insurance_company_en'      =>'required|unique:vehicle_insurance_companies|max:190'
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
        if(!Auth::user()->hasPermission('Insurance Companies','Update')){
            abort(403);
        }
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
        if(!Auth::user()->hasPermission('Insurance Companies','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_insurance_company_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_companies')->ignore($vehicleInsuranceCompany->id),
            ],
            'vehicle_insurance_company_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_insurance_companies')->ignore($vehicleInsuranceCompany->id),
            ]
        ]);
        $vehicleInsuranceCompany->vehicle_insurance_company_ar = $request->vehicle_insurance_company_ar;
        $vehicleInsuranceCompany->vehicle_insurance_company_en = $request->vehicle_insurance_company_en;


        if($vehicleInsuranceCompany->save()){
            return redirect(config('app.url').'/vms/VehicleInsuranceCompanies')->with('success_msg','تمت عملية التعديل بنجاح');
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
        if(!Auth::user()->hasPermission('Insurance Companies','Delete')){
            abort(403);
        }
        if($vehicleInsuranceCompany->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
