<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\VehicleOwner;

class VehicleOwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vOwners        = VehicleOwner::all();
        $pageTitle      = 'أسماء مالكي المركبات';
        return view('vms::vOwners.index',compact(['pageTitle','vOwners']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_owner_name_ar'      =>'required|unique:vehicle_owners|max:255',
            'vehicle_owner_name_en'      =>'required|unique:vehicle_owners|max:255',
            'vehicle_owner_identity'         =>'required|numeric|digits:10|unique:vehicle_owners'
        ]);

        $vOwner = new VehicleOwner([
            'vehicle_owner_name_ar'     =>$request->vehicle_owner_name_ar,
            'vehicle_owner_name_en'     =>$request->vehicle_owner_name_en,
            'vehicle_owner_identity'    =>$request->vehicle_owner_identity,
            'added_by'                  =>Auth::user()->id
        ]);

        if($vOwner->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleOwner $vehicleOwner)
    {
        $pageTitle = 'تعديل إسم المالك';
        return view('vms::vOwners.edit',compact(['pageTitle','vehicleOwner']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleOwner $vehicleOwner)
    {
        $request->validate([
            'vehicle_owner_name_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_owners')->ignore($vehicleOwner->id),
            ],
            'vehicle_owner_name_en' => [
                'required',
                'max:255',
                Rule::unique('vehicle_owners')->ignore($vehicleOwner->id),
            ],
            'vehicle_owner_identity' => [
                'required',
                'numeric',
                'digits:10',
                Rule::unique('vehicle_owners')->ignore($vehicleOwner->id)
            ]
        ]);
        $vehicleOwner->vehicle_owner_name_ar    = $request->vehicle_owner_name_ar;
        $vehicleOwner->vehicle_owner_name_en    = $request->vehicle_owner_name_en;
        $vehicleOwner->vehicle_owner_identity   = $request->vehicle_owner_identity;


        if($vehicleOwner->save()){
            return redirect('vms/VehicleOwners')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleOwner $vehicleOwner)
    {
        if($vehicleOwner->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
