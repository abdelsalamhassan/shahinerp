<?php

namespace Modules\Vms\Http\Controllers;

use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Modules\Vms\Entities\VehicleInsurancePolicy;
use function redirect;

class VehicleInsurancePolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Read') && !Auth::user()->hasPermission('Insurance Policies','Create')){
            abort(403);
        }
        $pageTitle          = "بوليصات التأمين على المركبات";
        $insuranceCompanies = VehicleInsuranceCompany::all();
        $insurancePolicies  = VehicleInsurancePolicy::with(['insuranceCompany','user'])->get();
        return view('vms::vInsurancePolicies.index',compact(['pageTitle','insuranceCompanies','insurancePolicies']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Create')){
            abort(403);
        }
        $request->validate([
            'insurance_company_id'  =>'required|integer|exists:vehicle_insurance_companies,id',
            'policy_number'         =>'required|string|unique:vehicle_insurance_policies|max:190',
            'start_date'            =>'required|date|before:expiry_date',
            'expiry_date'           =>'required|date|after:start_date'
        ]);
        $insurancePolicy                        = new VehicleInsurancePolicy;
        $insurancePolicy->insurance_company_id  = $request->insurance_company_id;
        $insurancePolicy->policy_number         = $request->policy_number;
        $insurancePolicy->start_date            = $request->start_date;
        $insurancePolicy->expiry_date           = $request->expiry_date;
        $insurancePolicy->added_by              = $request->user()->id;

        if($insurancePolicy->save()){
            return back()->with('success_msg','Data has been saved successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to save data'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleInsurancePolicy $vehicleInsurancePolicy)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Update')){
            abort(403);
        }
        $pageTitle          = "بوليصات التأمين على المركبات";
        $insuranceCompanies = VehicleInsuranceCompany::all();
        return view('vms::vInsurancePolicies.edit',compact(['pageTitle','insuranceCompanies','vehicleInsurancePolicy']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleInsurancePolicy $vehicleInsurancePolicy)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Update')){
            abort(403);
        }
        $request->validate([
            'insurance_company_id'  =>'required|integer|exists:vehicle_insurance_companies,id',
            'policy_number'         => [
                'required',
                'string',
                'max:190',
                Rule::unique('vehicle_insurance_policies')->ignore($vehicleInsurancePolicy->id)
            ],
            'start_date'            =>'required|date|before:expiry_date',
            'expiry_date'           =>'required|date|after:start_date'
        ]);
        $vehicleInsurancePolicy->insurance_company_id  = $request->insurance_company_id;
        $vehicleInsurancePolicy->policy_number         = $request->policy_number;
        $vehicleInsurancePolicy->start_date            = $request->start_date;
        $vehicleInsurancePolicy->expiry_date           = $request->expiry_date;

        if($vehicleInsurancePolicy->save()){
            return redirect(config('app.url').'/vms/VehicleInsurancePolicies')->with('success_msg','Data has been Updated successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to Update data'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleInsurancePolicy $vehicleInsurancePolicy)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Delete')){
            abort(403);
        }
        if($vehicleInsurancePolicy->delete()){
            return back()->with('success_msg','Insurance policy has been deleted successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed to delete insurance policy']);
        }
    }
}
