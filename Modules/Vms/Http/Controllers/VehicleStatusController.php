<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleStatus;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class VehicleStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Read') && !Auth::user()->hasPermission('Vehicles Statuses','Create')){
            abort(403);
        }
        $vStatuses     = VehicleStatus::all();
        $pageTitle  = 'حالات المركبات';
        return view('vms::vStatuses.index',compact(['pageTitle','vStatuses']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_status_ar'=>'required|unique:vehicle_statuses|max:190',
            'vehicle_status_en'=>'required|unique:vehicle_statuses|max:190'
        ]);

        $vStatus = new VehicleStatus([
            'vehicle_status_ar'   =>$request->vehicle_status_ar,
            'vehicle_status_en'   =>$request->vehicle_status_en,
            'added_by'          =>Auth::user()->id
        ]);

        if($vStatus->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleStatus $vehicleStatus)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل حالة مركبة';
        return view('vms::vStatuses.edit',compact(['pageTitle','vehicleStatus']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleStatus $vehicleStatus)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_status_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_statuses')->ignore($vehicleStatus->id),
            ],
            'vehicle_status_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_statuses')->ignore($vehicleStatus->id),
            ]
        ]);
        $vehicleStatus->vehicle_status_ar = $request->vehicle_status_ar;
        $vehicleStatus->vehicle_status_en = $request->vehicle_status_en;


        if($vehicleStatus->save()){
            return redirect(config('app.url').'/vms/VehicleStatuses')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleStatus $vehicleStatus)
    {
        if(!Auth::user()->hasPermission('Vehicles Statuses','Delete')){
            abort(403);
        }
        if($vehicleStatus->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
