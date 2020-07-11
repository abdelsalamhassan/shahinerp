<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Vms\Entities\VehicleServiceLocation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VehicleServiceLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Service Locations','Read') && !Auth::user()->hasPermission('Service Locations','Create')){
            abort(403);
        }
        $vServiceLocations        = VehicleServiceLocation::all();
        $pageTitle      = 'أماكن الخدمات';
        return view('vms::vServiceLocations.index',compact(['pageTitle','vServiceLocations']));
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Service Locations','Create')){
            abort(403);
        }
        $request->validate([
            'vehicle_service_location_ar'      =>'required|unique:vehicle_service_locations|max:190',
            'vehicle_service_location_en'      =>'required|unique:vehicle_service_locations|max:190'
        ]);

        $vServiceLocations = new VehicleServiceLocation([
            'vehicle_service_location_ar'      =>$request->vehicle_service_location_ar,
            'vehicle_service_location_en'      =>$request->vehicle_service_location_en,
            'added_by'                          =>Auth::user()->id
        ]);

        if($vServiceLocations->save()){
            return back()->with('success_msg','تمت عملية الإضافة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية الإضافة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @return Response
     */
    public function edit(VehicleServiceLocation $vehicleServiceLocation)
    {
        if(!Auth::user()->hasPermission('Service Locations','Update')){
            abort(403);
        }
        $pageTitle = 'تعديل مكان خدمة';
        return view('vms::vServiceLocations.edit',compact(['pageTitle','vehicleServiceLocation']));
    }

    /**
     * Update the specified resource in storage.
     * @param  Request $request
     * @return Response
     */
    public function update(Request $request, VehicleServiceLocation $vehicleServiceLocation)
    {
        if(!Auth::user()->hasPermission('Service Locations','Update')){
            abort(403);
        }
        $request->validate([
            'vehicle_service_location_ar' => [
                'required',
                'max:190',
                Rule::unique('vehicle_service_locations')->ignore($vehicleServiceLocation->id),
            ],
            'vehicle_service_location_en' => [
                'required',
                'max:190',
                Rule::unique('vehicle_service_locations')->ignore($vehicleServiceLocation->id),
            ]
        ]);
        $vehicleServiceLocation->vehicle_service_location_ar = $request->vehicle_service_location_ar;
        $vehicleServiceLocation->vehicle_service_location_en = $request->vehicle_service_location_en;


        if($vehicleServiceLocation->save()){
            return redirect(config('app.url').'/vms/VehicleServiceLocations')->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @return Response
     */
    public function destroy(VehicleServiceLocation $vehicleServiceLocation)
    {
        if(!Auth::user()->hasPermission('Service Locations','Delete')){
            abort(403);
        }
        if($vehicleServiceLocation->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}
