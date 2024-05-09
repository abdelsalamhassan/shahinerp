<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Vms\Entities\VehicleInsuranceCompany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\VehicleInsurancePolicy;
use Modules\Vms\Http\Requests\UpdateVehicleInsuranceCompanyRequest;
use Modules\Vms\Http\Requests\VehicleInsuranceCompanyRequest;
use Yajra\DataTables\Facades\DataTables;
class VehicleInsuranceCompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Response
     */
    public function index(Request $request)
    {
        if(!Auth::user()->hasPermission('Insurance Companies','Read') && !Auth::user()->hasPermission('Insurance Companies','Create')){
            abort(403);
        }
        $vInsuranceCompanies        = VehicleInsuranceCompany::with('user');
        $pageTitle= __('vms::vehicle.vehicles_insurance_companies');
        if($request->ajax()){
            return DataTables::of($vInsuranceCompanies)
                ->addColumn('options',function ($row){
                    $insuranceCompanies = VehicleInsurancePolicy::where('insurance_company_id', $row->id)->get();
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_vehicleInsuranceCompany_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' .
                        (!count(($insuranceCompanies)) ?'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('vehicleInsuranceCompany.destroy', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>':'');
                })
                ->rawColumns(['options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('vms::vInsuranceCompanies.index',compact(['pageTitle','vInsuranceCompanies']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(VehicleInsuranceCompanyRequest $request)
    {
        if(!Auth::user()->hasPermission('Insurance Companies','Create')){
            abort(403);
        }

        $vInsuranceCompany = new VehicleInsuranceCompany([
            'vehicle_insurance_company_ar'      =>$request->vehicle_insurance_company_ar,
            'vehicle_insurance_company_en'      =>$request->vehicle_insurance_company_en,
            'added_by'                          =>Auth::user()->id
        ]);

        try {
            if($vInsuranceCompany->save()){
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
        if(!Auth::user()->hasPermission('Insurance Companies','Update')){
            abort(403);
        }
        $vehicleInsuranceCompany= VehicleInsuranceCompany::find($request->id);
        return response()->json($vehicleInsuranceCompany);
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(UpdateVehicleInsuranceCompanyRequest $request)
    {
        if(!Auth::user()->hasPermission('Insurance Companies','Update')){
            abort(403);
        }
        $vehicleInsuranceCompany= VehicleInsuranceCompany::find($request->vehicleInsuranceCompany_id);

        $vehicleInsuranceCompany->vehicle_insurance_company_ar = $request->vehicle_insurance_company_ar;
        $vehicleInsuranceCompany->vehicle_insurance_company_en = $request->vehicle_insurance_company_en;
        $vehicleInsuranceCompany->updated_by        = auth()->user()->id;

        try {
            if ($vehicleInsuranceCompany->save()) {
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
        if(!Auth::user()->hasPermission('Insurance Companies','Delete')){
            abort(403);
        }

        $vehicleInsuranceCompany = VehicleInsuranceCompany::find($request->id);
        $insuranceCompanies = VehicleInsurancePolicy::where('insurance_company_id', $request->id)->get();
        if (count($insuranceCompanies))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('vms::vehicle.Can not delete used  insurance companies'),
            ],500);
        }
        if (!$vehicleInsuranceCompany) {
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [],
                'message'   => __('vms::vehicle.VehicleInsuranceCompany not Found'),
            ],404);
        }
        try {
            if ($vehicleInsuranceCompany->delete()) {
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
