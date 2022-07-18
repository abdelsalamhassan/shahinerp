<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Production\Entities\Delivery;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Production\Entities\Job;

class DeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle  = 'Deliveries';
        $job        = Job::get();
        $vechiles   = Vehicle::get();
        $drivers    = VehicleDriver::get();
        $deliveries =  Delivery::with('vehicle','vehicleDriver')->get();
        // dd($deliveries);
        return view('production::deliveries.index' , compact('pageTitle' , 'deliveries' , 'vechiles', 'drivers' , 'job'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::deliveries.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'delivery_date'        => 'required|date' ,
            'delivery_note_number' => 'required|integer',
            'departure_date'       => 'required|date' ,
            'job_id'               => 'required|integer|exists:jobs,id',
            'vehicle_id'           => 'required|integer|exists:vehicles,id',
            'driver_id'            => 'required|integer|exists:vehicle_drivers,id' ,
            'arrival_date'         => 'required|date' ,
            'departure_km'         => 'required|integer' ,
            'arrival_km'           => 'required|integer' ,
            'delivery_note_file'   => 'required|file'

        ]);

        $filePath = $request->file('delivery_note_file')->store('production/deliveries/delivery_note_file');

        if(!$filePath){
            return back()->withErrors(['error'=>'Failed to upload file']);
        }

        $delivery = Delivery::create([
            'delivery_date'        => $request->delivery_date ,
            'delivery_note_number' => $request->delivery_note_number,
            'departure_date'       => $request->departure_date,
            'job_id'               => $request->job_id,
            'vehicle_id'           => $request->vehicle_id,
            'driver_id'            => $request->driver_id,
            'arrival_date'         => $request->arrival_date,
            'departure_km'         => $request->departure_km,
            'arrival_km'           => $request->arrival_km ,
            'delivery_note_file'   => $filePath ,
            'created_by'           => Auth::id() 
        ]);

        if(!$delivery){
            return back()->withErrors(['error'=>'Failed to insert delivery']);
        }else{
            return back()->with(['success_msg'=>'Delivering has been registred successfully']);
        }
 
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $pageTitle  = "Edit Delivery";
        $deliveries = Delivery::findOrFail($id);
        $vechiles   = Vehicle::get();
        $drivers    = VehicleDriver::get();
        $job        = Job::get();


        return view('production::deliveries.edit' , compact('pageTitle' , 'deliveries' , 'vechiles' , 'drivers' , 'job'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'delivery_date'        => 'required|date' ,
            'delivery_note_number' => 'required|integer',
            'departure_date'       => 'required|date' ,
            'job_id'               => 'required|integer|exists:jobs,id',
            'vehicle_id'           => 'required|integer|exists:vehicles,id' ,
            'driver_id'            => 'required|integer|exists:vehicle_drivers,id' ,
            'arrival_date'         => 'required|date' ,
            'departure_km'         => 'required|integer' ,
            'arrival_km'           => 'required|integer' 
   
        ]);
        $deliveries=Delivery::findOrFail($id);
        $deliveries->delivery_date          = $request->delivery_date;
        $deliveries->delivery_note_number   = $request->delivery_note_number;
        $deliveries->departure_date         = $request->departure_date;
        $deliveries->job_id                 = $request->job_id;
        $deliveries->vehicle_id             = $request->vehicle_id;
        $deliveries->driver_id              = $request->driver_id;
        $deliveries->arrival_date           = $request->arrival_date;
        $deliveries->departure_km           = $request->departure_km;
        $deliveries->arrival_km             = $request->arrival_km;
        // $deliveries -> created_by           = Auth::id();
        $deliveries -> save();


        return redirect(route('deliveries.index'))->with(['success_msg'=>'Delivering has been updated successfully']);

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $deliveries=Delivery::findorFail($id);
        $deliveries->delete();
        return back()->with(['success_msg'=>"Delivering has been deleted success"]);
    }


    public function downloadFile(  Delivery $fileName)
    {
        // $pathFile = storage_path('production/deliveries/delivery_note_file/'.$file->file_path,$file->original_file_name);
        //$pathFile = storage_path('production/deliveries/delivery_note_file');
            return Storage::download($fileName->delivery_note_file);
       
    }
} 
