<?php

namespace Modules\Vms\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Vms\Entities\TrafficViolation;
use Modules\Vms\Entities\TrafficViolationType;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;

class TrafficViolationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Read') && !Auth::user()->hasPermission('Traffic Violations','Create')){
            abort(403);
        }
        $violationTypes = TrafficViolationType::all();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers        = VehicleDriver::all();
        $violations     = TrafficViolation::with(['violationType','vehicle','driver','user'])->get();
        $pageTitle      = 'المخالفات المرورية';
        $lang           = app()->getLocale();
        return view('vms::violations.index',compact(['pageTitle','violationTypes','vehicles','drivers','violations', 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Read') && !Auth::user()->hasPermission('Traffic Violations','Create')){
            abort(403);
        }
        $request->validate([
            'violation_type_id' => 'required|integer|exists:traffic_violation_types,id',
            'violation_number'  => 'required|unique:traffic_violations|max:190',
            'violation_date'    => 'required|date',
            'vehicle_id'        => 'required|integer|exists:vehicles,id',
            'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
            'violation_value'   => 'required|numeric|min:1',
            'is_paid'           => 'boolean',
            'violation_notes'   => 'string|nullable'
        ]);

        $violation = new TrafficViolation([
            'violation_type_id' => $request->violation_type_id,
            'violation_number'  => $request->violation_number,
            'violation_date'    => $request->violation_date,
            'vehicle_id'        => $request->vehicle_id,
            'driver_id'         => $request->driver_id,
            'violation_value'   => $request->violation_value,
            'is_paid'           => $request->is_paid,
            'violation_notes'   => $request->violation_notes,
            'added_by'          => Auth::user()->id
        ]);
        if($violation->save()){
            return back()->with('success_msg','تمت عملية إضافة المخالفة بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية إضافة المخالفة'])->withInput($request->input());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(TrafficViolation $trafficViolation)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Read') && !Auth::user()->hasPermission('Traffic Violations','Create')){
            abort(403);
        }
        $violationTypes = TrafficViolationType::all();
        $vehicles       = Vehicle::where('is_external_vehicle','=',false)->where('vehicle_ownership_status_id','!=',3)->latest()->get();
        $drivers        = VehicleDriver::all();
        $pageTitle      = 'المخالفات المرورية';
        return view('vms::violations.edit',compact(['pageTitle','violationTypes','vehicles','drivers','trafficViolation']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param TrafficViolation $trafficViolation
     * @return Response
     */
    public function update(Request $request, TrafficViolation $trafficViolation)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Update')){
            abort(403);
        }
        $request->validate([
            'violation_type_id' => 'required|integer|exists:traffic_violation_types,id',
            'violation_number'  => [
                'required',
                'max:190',
                Rule::unique('traffic_violations')->ignore($trafficViolation->id),
            ],
            'violation_date'    => 'required|date',
            'vehicle_id'        => 'required|integer|exists:vehicles,id',
            'driver_id'         => 'required|integer|exists:vehicle_drivers,id',
            'violation_value'   => 'required|numeric|min:1',
            'is_paid'           => 'boolean',
            'violation_notes'   => 'string|nullable'
        ]);


        $trafficViolation->violation_type_id    = $request->violation_type_id;
        $trafficViolation->violation_number     = $request->violation_number;
        $trafficViolation->violation_date       = $request->violation_date;
        $trafficViolation->vehicle_id           = $request->vehicle_id;
        $trafficViolation->driver_id            = $request->driver_id;
        $trafficViolation->violation_value      = $request->violation_value;
        $trafficViolation->is_paid              = $request->is_paid;
        $trafficViolation->violation_notes      = $request->violation_notes;



        if($trafficViolation->save()){
            return redirect(url('/vms/TrafficViolations'))->with('success_msg','تمت عملية التعديل بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية التعديل'])->withInput($request->input());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(TrafficViolation $trafficViolation)
    {
        if(!Auth::user()->hasPermission('Traffic Violations','Delete')){
            abort(403);
        }
        if($trafficViolation->delete()){
            return back()->with('success_msg','تمت عملية الحذف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية حذف العنصر']);
        }
    }
}