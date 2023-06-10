<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleKeyType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleKeyTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Keys Types','Read') && !Auth::user()->hasPermission('Keys Types','Create')){
            abort(403);
        }
        $vehicleKeyTypes  = VehicleKeyType::all();
        $lang      = app()->getLocale();

        $pageTitle  = 'أنواع مفاتيح المركبات';
        return view('vms::vKeyTypes.index',compact(['pageTitle','vehicleKeyTypes' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Keys Types','Create')){
            abort(403);
        }
        $request->validate([
            'key_type_ar'      =>'required|unique:vehicle_key_types|max:190',
            'key_type_en'      =>'required|unique:vehicle_key_types|max:190'
        ]);

       $vKeyType = new VehicleKeyType([
            'key_type_ar'   =>$request->key_type_ar,
            'key_type_en'   =>$request->key_type_en,
            'added_by'      =>Auth::user()->id
        ]);

        if($vKeyType->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }
    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleKeyType $VehicleKeyType)
    {
        if(!Auth::user()->hasPermission('Keys Types','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل تصنيف المركبة';
        return view('vms::vKeyTypes.edit',compact(['pageTitle','VehicleKeyType']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleKeyType $VehicleKeyType)
    {
        if(!Auth::user()->hasPermission('Keys Types','Update')){
            abort(403);
        }
        $request->validate([
            'key_type_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_key_types')->ignore($VehicleKeyType->id),
            ],
            'key_type_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_key_types')->ignore($VehicleKeyType->id),
            ]
        ]);
        $VehicleKeyType->key_type_ar = $request->key_type_ar;
        $VehicleKeyType->key_type_en = $request->key_type_en;


        if($VehicleKeyType->save()){
            return redirect(url('/vms/VehicleKeyTypes'))->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleKeyType $VehicleKeyType)
    {
        if(!Auth::user()->hasPermission('Keys Types','Delete')){
            abort(403);
        }
        if($VehicleKeyType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}