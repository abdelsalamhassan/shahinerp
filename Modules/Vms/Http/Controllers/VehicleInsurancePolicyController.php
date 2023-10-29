<?php

namespace Modules\Vms\Http\Controllers;

use Modules\Vms\Entities\Vehicle;
use function compact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Modules\Vms\Entities\VehicleInsurancePolicy;
use Modules\Vms\Http\Requests\UpdateVehicleInsurancePoliciesRequest;
use Modules\Vms\Http\Requests\VehicleInsurancePoliciesRequest;
use Yajra\DataTables\Facades\DataTables;
use function redirect;

class VehicleInsurancePolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Read') && !Auth::user()->hasPermission('Insurance Policies','Create')){
            abort(403);
        }
        $insuranceCompanies = VehicleInsuranceCompany::all();
        $insurancePolicies  = VehicleInsurancePolicy::with(['insuranceCompany','user']);
        $pageTitle= __('vms::vehicle.vehicles_insurance_policies');
        $lang      = app()->getLocale();
        if($request->ajax()){
            return DataTables::of($insurancePolicies)
                ->addColumn('options',function ($row){
                    $vehicles = Vehicle::where('vehicle_insurance_policy_id', $row->id)->get();

                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleInsurancePolicy_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count($vehicles)?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleInsurancePolicy.destroy', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>':'');
                })
                ->editColumn('insurance_company.vehicle_insurance_company_ar', function($row)use($lang){
                    return $lang=='en'?$row->insuranceCompany->vehicle_insurance_company_en:$row->insuranceCompany->vehicle_insurance_company_ar;
                })
                ->rawColumns(['options','vehicle_insurance_company_ar'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vInsurancePolicies.index',compact(['pageTitle','insuranceCompanies','insurancePolicies','lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleInsurancePoliciesRequest $request)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Create')){
            abort(403);
        }

        $insurancePolicy                        = new VehicleInsurancePolicy;
        $insurancePolicy->insurance_company_id  = $request->insurance_company_id;
        $insurancePolicy->policy_number         = $request->policy_number;
        $insurancePolicy->start_date            = $request->start_date;
        $insurancePolicy->expiry_date           = $request->expiry_date;
        $insurancePolicy->added_by              = $request->user()->id;

        try {
            if($insurancePolicy->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.added_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('vms::vehicle.add_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Update')){
            abort(403);
        }
        $vehicleInsurancePolicy= VehicleInsurancePolicy::with('insuranceCompany')->find($request->id);
        return response()->json($vehicleInsurancePolicy);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleInsurancePoliciesRequest $request)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Update')){
            abort(403);
        }
        $vehicleInsurancePolicy= VehicleInsurancePolicy::find($request->vehicleInsurancePolicy_id);

        $vehicleInsurancePolicy->insurance_company_id  = $request->insurance_company_id;
        $vehicleInsurancePolicy->policy_number         = $request->policy_number;
        $vehicleInsurancePolicy->start_date            = $request->start_date;
        $vehicleInsurancePolicy->expiry_date           = $request->expiry_date;
        $vehicleInsurancePolicy->updated_by        = auth()->user()->id;

        try {
            if ($vehicleInsurancePolicy->save()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('vms::vehicle.updated_successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   =>  __('vms::vehicle.update_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return JsonResponse
     */
    public function destroy(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Policies','Delete')){
            abort(403);
        }

        $vehicleInsurancePolicy = VehicleInsurancePolicy::find($request->id);
        $vehicles = Vehicle::where('vehicle_insurance_policy_id', $request->id)->get();
        if (count($vehicles))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used vehicle insurance policies'),
            ],500);
        }
        if (!$vehicleInsurancePolicy) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleInsurancePolicy not Found'),
            ],404);
        }
        try {
            if ($vehicleInsurancePolicy->delete()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('vms::vehicle.deleted_successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('vms::vehicle.delete_failed'),
                ],500);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
            ],500);
        }
    }
}
