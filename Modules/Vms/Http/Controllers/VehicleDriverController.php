<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleDriver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleDriverController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Read') && !Auth::user()->hasPermission('Vehicles Drivers','Create')){
            abort(403);
        }
        $vDrivers   = VehicleDriver::all();
        $pageTitle  = 'سائقي المركبات';
        return view('vms::vDrivers.index',compact(['pageTitle','vDrivers']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Create')){
            abort(403);
        }
        $request->validate([
            'employee_id'               =>'required|numeric|digits_between:1,20|unique:vehicle_drivers',
            'employee_name_ar'          =>'required|string|max:190',
            'employee_name_en'          =>'required|string|max:190',
            'employee_identity'         =>'numeric|nullable|digits:10|unique:vehicle_drivers',
            'employee_mobile_number'    =>'numeric|nullable|digits:10|unique:vehicle_drivers'
        ]);

        $vDriver = new VehicleDriver([
            'employee_id'               =>$request->employee_id,
            'employee_name_ar'          =>$request->employee_name_ar,
            'employee_name_en'          =>$request->employee_name_en,
            'employee_identity'         =>$request->employee_identity,
            'employee_mobile_number'    =>$request->employee_mobile_number,
            'added_by'                  =>Auth::user()->id
        ]);

        if($vDriver->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleDriver $vehicleDriver)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل سائق المركبة';
        return view('vms::vDrivers.edit',compact(['pageTitle','vehicleDriver']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleDriver $vehicleDriver)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Update')){
            abort(403);
        }
        $request->validate([
            'employee_id' => [
                'required',
                'numeric',
                'digits_between:1,20',
                Rule::unique('vehicle_drivers')->ignore($vehicleDriver->id),
            ],
            'employee_name_ar'          =>'required|string|max:190',
            'employee_name_en'          =>'required|string|max:190',
            'employee_identity' => [
                'numeric',
                'nullable',
                'digits:10',
                Rule::unique('vehicle_drivers')->ignore($vehicleDriver->id)
            ],
            'employee_mobile_number' => [
                'numeric',
                'nullable',
                'digits:10',
                Rule::unique('vehicle_drivers')->ignore($vehicleDriver->id)
            ]
        ]);
        $vehicleDriver->employee_id             = $request->employee_id;
        $vehicleDriver->employee_name_ar        = $request->employee_name_ar;
        $vehicleDriver->employee_name_en        = $request->employee_name_en;
        $vehicleDriver->employee_identity       = $request->employee_identity;
        $vehicleDriver->employee_mobile_number  = $request->employee_mobile_number;


        if($vehicleDriver->save()){
            return redirect(config('app.url').'/vms/VehicleDrivers')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleDriver $vehicleDriver)
    {
        if(!Auth::user()->hasPermission('Vehicles Drivers','Delete')){
            abort(403);
        }
        if($vehicleDriver->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
