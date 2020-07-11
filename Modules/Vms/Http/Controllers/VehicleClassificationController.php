<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleClassification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleClassificationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Read') && !Auth::user()->hasPermission('Vehicles Classifications','Create')){
            abort(403);
        }
        $vClassifications        = VehicleClassification::all();
        $pageTitle               = 'تصنيف المركبات';
        return view('vms::vClassifications.index',compact(['pageTitle','vClassifications']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_classification_ar'      =>'required|unique:vehicle_classifications|max:190',
            'vehicle_classification_en'      =>'required|unique:vehicle_classifications|max:190'
        ]);

        $vClassification = new VehicleClassification([
            'vehicle_classification_ar'      =>$request->vehicle_classification_ar,
            'vehicle_classification_en'      =>$request->vehicle_classification_en,
            'added_by'                       =>Auth::user()->id
        ]);

        if($vClassification->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleClassification $vehicleClassification)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل تصنيف المركبة';
        return view('vms::vClassifications.edit',compact(['pageTitle','vehicleClassification']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleClassification $vehicleClassification)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_classification_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_classifications')->ignore($vehicleClassification->id),
            ],
            'vehicle_classification_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_classifications')->ignore($vehicleClassification->id),
            ]
        ]);
        $vehicleClassification->vehicle_classification_ar = $request->vehicle_classification_ar;
        $vehicleClassification->vehicle_classification_en = $request->vehicle_classification_en;


        if($vehicleClassification->save()){
            return redirect(config('app.url').'/vms/VehicleClassifications')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleClassification $vehicleClassification)
    {
        if(!Auth::user()->hasPermission('Vehicles Classifications','Delete')){
            abort(403);
        }
        if($vehicleClassification->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
