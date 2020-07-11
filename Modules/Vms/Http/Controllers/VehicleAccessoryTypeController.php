<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleAccessoryType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleAccessoryTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Accessories Types','Read') && !Auth::user()->hasPermission('Accessories Types','Create')){
            abort(403);
        }
        $vehicleAccessoryTypes  = VehicleAccessoryType::all();
        $pageTitle  = 'أنواع ملحقات المركبات';
        return view('vms::vAccessoryTypes.index',compact(['pageTitle','vehicleAccessoryTypes']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Create')){
            abort(403);
        }
        $request->validate([
            'accessory_type_ar'      =>'required|unique:vehicle_accessory_types|max:190',
            'accessory_type_en'      =>'required|unique:vehicle_accessory_types|max:190'
        ]);

        $vAccessoryType = new VehicleAccessoryType([
            'accessory_type_ar'   =>$request->accessory_type_ar,
            'accessory_type_en'   =>$request->accessory_type_en,
            'added_by'      =>Auth::user()->id
        ]);

        if($vAccessoryType->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleAccessoryType $vehicleAccessoryType)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل ملحق المركبة';
        return view('vms::vAccessoryTypes.edit',compact(['pageTitle','vehicleAccessoryType']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleAccessoryType $vehicleAccessoryType)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Update')){
            abort(403);
        }
        $request->validate([
            'accessory_type_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_accessory_types')->ignore($vehicleAccessoryType->id),
            ],
            'accessory_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_accessory_types')->ignore($vehicleAccessoryType->id),
            ]
        ]);
        $vehicleAccessoryType->accessory_type_ar = $request->accessory_type_ar;
        $vehicleAccessoryType->accessory_type_en = $request->accessory_type_en;


        if($vehicleAccessoryType->save()){
            return redirect(config('app.url').'/vms/VehicleAccessoryTypes')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleAccessoryType $vehicleAccessoryType)
    {
        if(!Auth::user()->hasPermission('Accessories Types','Delete')){
            abort(403);
        }
        if($vehicleAccessoryType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
