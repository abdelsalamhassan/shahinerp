<?php

namespace Modules\Vms\Http\Controllers;

use function compact;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Modules\Vms\Entities\VehicleInsurancePolicy;

class VehicleInsurancePolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle          = "بوليصات التأمين على المركبات";
        $insuranceCompanies = VehicleInsuranceCompany::all();
        $insurancePolicies  = VehicleInsurancePolicy::with('insuranceCompany');
        return view('vms::vInsurancePolicies.index',compact(['pageTitle','insuranceCompanies','insurancePolicies']));
    }


    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
    }

    /**
     * Show the specified resource.
     * @return Response
     */
    public function show()
    {
        return view('vms::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit()
    {
        return view('vms::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy()
    {
    }
}
