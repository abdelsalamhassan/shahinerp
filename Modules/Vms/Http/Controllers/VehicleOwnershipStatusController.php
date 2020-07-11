<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleOwnershipStatus;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class VehicleOwnershipStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Read') && !Auth::user()->hasPermission('Ownership Statuses','Create')){
            abort(403);
        }
        $vOwnershipStatuses     = VehicleOwnershipStatus::all();
        $pageTitle  = 'أنواع المركبات';
        return view('vms::vOwnershipStatuses.index',compact(['pageTitle','vOwnershipStatuses']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_ownership_status_ar'=>'required|unique:vehicle_ownership_statuses|max:190',
            'vehicle_ownership_status_en'=>'required|unique:vehicle_ownership_statuses|max:190'
        ]);

        $vOwnershipStatus = new VehicleOwnershipStatus([
            'vehicle_ownership_status_ar'   =>$request->vehicle_ownership_status_ar,
            'vehicle_ownership_status_en'   =>$request->vehicle_ownership_status_en,
            'added_by'          =>Auth::user()->id
        ]);

        if($vOwnershipStatus->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleOwnershipStatus $vehicleOwnershipStatus)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل نوع مركبة';
        return view('vms::vOwnershipStatuses.edit',compact(['pageTitle','vehicleOwnershipStatus']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleOwnershipStatus $vehicleOwnershipStatus)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_ownership_status_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_ownership_statuses')->ignore($vehicleOwnershipStatus->id),
            ],
            'vehicle_ownership_status_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_ownership_statuses')->ignore($vehicleOwnershipStatus->id),
            ]
        ]);
        $vehicleOwnershipStatus->vehicle_ownership_status_ar = $request->vehicle_ownership_status_ar;
        $vehicleOwnershipStatus->vehicle_ownership_status_en = $request->vehicle_ownership_status_en;


        if($vehicleOwnershipStatus->save()){
            return redirect(config('app.url').'/vms/VehicleOwnershipStatuses')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleOwnershipStatus $vehicleOwnershipStatus)
    {
        if(!Auth::user()->hasPermission('Ownership Statuses','Delete')){
            abort(403);
        }
        if($vehicleOwnershipStatus->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
