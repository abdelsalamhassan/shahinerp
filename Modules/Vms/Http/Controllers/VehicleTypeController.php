<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Vms\Entities\VehicleType;
use Modules\Vms\Entities\VehicleClassification;
use Illuminate\Validation\Rule;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $vTypes     = VehicleType::with('vehicleClassification')->get();
        $vClasses   = VehicleClassification::all();
        $pageTitle  = 'أنواع المركبات';
        return view('vms::vTypes.index',compact(['pageTitle','vTypes','vClasses']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_type_ar'           => 'required|unique:vehicle_types|max:255',
            'vehicle_type_en'           => 'required|unique:vehicle_types|max:255',
            'vehicle_profile_pic'       => 'required|file|image|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:1024'
        ]);

        if($request->hasFile('vehicle_profile_pic')){
            $filePath = $request->file('vehicle_profile_pic')->store('public/vehicle_profile');
            if($filePath){
                $vType = new VehicleType([
                    'vehicle_classification_id' => $request->vehicle_classification_id,
                    'vehicle_type_ar'           => $request->vehicle_type_ar,
                    'vehicle_type_en'           => $request->vehicle_type_en,
                    'vehicle_profile_pic'       => $filePath,
                    'added_by'                  => Auth::user()->id
                ]);

                if($vType->save()){
                    return back()->with('success_msg','تمت عملية الإضافة بنجاح');
                }
            }
        }
        return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleType $vehicleType)
    {
        $pageTitle = 'تعديل نوع مركبة';
        $vClasses   = VehicleClassification::all();
        return view('vms::vTypes.edit',compact(['pageTitle','vehicleType','vClasses']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleType $vehicleType)
    {
        $request->validate([
            'vehicle_classification_id' => 'required|integer|exists:vehicle_classifications,id',
            'vehicle_type_ar' => [
                'required',
                'max:255',
                Rule::unique('vehicle_types')->ignore($vehicleType->id),
            ],
            'vehicle_type_en' => [
                'required',
                'max:255',
                Rule::unique('vehicle_types')->ignore($vehicleType->id),
            ],
            'vehicle_profile_pic'   => 'sometimes|file|image|mimes:jpeg,jpg,png,bmp,tiff,gif,svg|max:1024'
        ]);
        $vehicleType->vehicle_classification_id = $request->vehicle_classification_id;
        $vehicleType->vehicle_type_ar           = $request->vehicle_type_ar;
        $vehicleType->vehicle_type_en           = $request->vehicle_type_en;

        if($request->hasFile('vehicle_profile_pic')){
            $filePath = $request->file('vehicle_profile_pic')->store('public/vehicle_profile');
            if($filePath){
                $vehicleType->vehicle_profile_pic = $filePath;
            }
        }

        if($vehicleType->save()){
            return redirect('vms/VehicleTypes')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleType $vehicleType)
    {
        if($vehicleType->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
