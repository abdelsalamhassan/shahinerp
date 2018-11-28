<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleColor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleColorController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vColors        = VehicleColor::all();
        $pageTitle      = 'الوان المركبات';
        return view('vms::vColors.index',compact(['pageTitle','vColors']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_color_ar'      =>'required|unique:vehicle_colors|max:255',
            'vehicle_color_en'      =>'required|unique:vehicle_colors|max:255'
        ]);

        $vColor = new VehicleColor([
            'vehicle_color_ar'      =>$request->vehicle_color_ar,
            'vehicle_color_en'      =>$request->vehicle_color_en,
            'added_by'              =>Auth::user()->id
        ]);

        if($vColor->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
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
    public function edit(VehicleColor $vehicleColor)
    {
        $pageTitle = 'تعديل لون مركبة';
        return view('vms::vColors.edit',compact(['pageTitle','vehicleColor']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleColor $vehicleColor)
    {
        $request->validate([
            'vehicle_color_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_colors')->ignore($vehicleColor->id),
            ],
            'vehicle_color_en' => [
                'required',
                'max:255',
                Rule::unique('vehicle_colors')->ignore($vehicleColor->id),
            ]
        ]);
        $vehicleColor->vehicle_color_ar = $request->vehicle_color_ar;
        $vehicleColor->vehicle_color_en = $request->vehicle_color_en;


        if($vehicleColor->save()){
            return redirect('vms/VehicleColors')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleColor $vehicleColor)
    {
        if($vehicleColor->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
