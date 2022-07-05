<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel as Excel;
use Modules\production\Entities\Job;
use Modules\Production\Entities\Retrieve;
use Modules\Management\Entities\User;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Illuminate\Support\Facades\Storage;
use \PhpOffice\PhpSpreadsheet\Shared\Date;


class RetrievesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle= 'Retrieves';
        $users= User::where('is_active',true)->latest()->get();
        $jobs= Job::with('contract.customer')->latest()->get();
        $vehicles= Vehicle::all();
        $vehicle_drivers= VehicleDriver::all();
        $retrieves= Retrieve::with('job.contract.customer','user')->latest()->get();

        return view('production::retrieves.index',compact('pageTitle','users','jobs',
                                    'vehicles','vehicle_drivers','retrieves'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
      // dd($request->all(),$request->allFiles());
        if (!Auth::user()->hasPermission('Retrieve Files', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_id'        => 'required|exists:jobs,id',
            'vehicle_id'    => 'required|exists:vehicles,id',
            'driver_id'     => 'required|exists:vehicle_drivers,id',

           // 'retrieve_file_name' => 'required|file|mimes:xlsx|max:1024',
            'retrieve_file_name' => 'required|file',

           // 'file_path' => 'required',
           // 'notes' => 'required,
            'return_number' => 'required',
            'return_date'   => 'required',
            'departure_date'   => 'required',
            'arrival_date'   => 'required',
            'departure_km'  => 'required',
            'arrival_km'    => 'required',
            'weight_no_load'=> 'required',
            'weight_on_load'=> 'required',
            'return_reason' => 'required'
        ]);

        $retrieve_file_name = $request->file('retrieve_file_name')->getClientOriginalName();
        $filePath = $request->file('retrieve_file_name')->store('retrieves');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'Failed To Store Retrieve File']);
        }

        $duplicate = Retrieve::where([
            ['job_id',$request->job_id],
            ['vehicle_id', $request->vehicle_id],
            ['driver_id', $request->driver_id],
            ['return_number', $request->return_number],
            ])->first();

        if($duplicate){
            return back()->withErrors(['error'=>'You already added this retrieve before.']);
        }

        $retrieve = Retrieve::create([
            'job_id'             =>  request('job_id'),
            'vehicle_id'         =>  request('vehicle_id'),
            'driver_id'          =>  request('driver_id'),

            'retrieve_file_name' => $retrieve_file_name,
            'file_path'          => $filePath,
            'notes'              => request('notes'),

            'return_number'      => request('return_number'),
            'return_date'        => request('return_date'),
            'departure_date'     => request('return_date'),
            'arrival_date'       => request('return_date'),
            'departure_km'       => request('departure_km'),
            'arrival_km'         => request('arrival_km'),
            'weight_no_load'     => request('weight_no_load'),
            'weight_on_load'     => request('weight_on_load'),
            'return_reason'      => request('return_reason'),
            'vehicle_name'       => request('vehicle_name'),
            'driver_name'        => request('driver_name'),
            'created_by'         => auth()->user()->id
        ]);

        if ($retrieve) {
            return back()->with(['success_msg' => 'Retrieve has been created successfully']);
        }else{
            return back()->withErrors(['msg' => 'Failed to create Retrieve']);
        }
    }

    /*

    public function uploadFile(Retrieve $file)
    {
        if (!Auth::user()->hasPermission('Retrieve Files', 'Read')) {
            abort(403);
        }
        $path = storage_path('app/'.$file->file_path,$file->retrieve_file_name);

        // return $file->file($path);

        return response()->file($path);
    }

   */
    public function downloadFile(Retrieve $file)
    {
        if (!Auth::user()->hasPermission('Retrieve Files', 'Read')) {
            abort(403);
        }
        $path = storage_path('app/'.$file->file_path,$file->retrieve_file_name);

        // return $file->file($path);

        return response()->download($path);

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

        $pageTitle = "Edit Retrieve";
        $jobs= Job::with('contract.customer')->latest()->get();
        $vehicles  = Vehicle::all();
        $vehicle_drivers  = VehicleDriver::all();
        $retrieve = Retrieve::findOrFail($id);
        return view('production::retrieves.edit',compact(['pageTitle','jobs','vehicles','vehicle_drivers','retrieve']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Retrieve $retrieve)
    {
        //
        $request->validate([
            'job_id'        => 'required|exists:jobs,id',
            'vehicle_id'    => 'required|exists:vehicles,id',
            'driver_id'     => 'required|exists:vehicle_drivers,id',
            'return_number' => 'required',
            'return_date'   => 'required',
            'departure_date'   => 'required',
            'arrival_date'   => 'required',
            'departure_km'  => 'required',
            'arrival_km'    => 'required',
            'weight_no_load'=> 'required',
            'weight_on_load'=> 'required',
            'return_reason' => 'required'
        ]);

        if($retrieve->job_id == $request->job_id && $retrieve->vehicle_id == $request->vehicle_id &&
            $retrieve->driver_id == $request->driver_id && $retrieve->return_number == $request->return_number &&
            $retrieve->return_date == $request->return_date &&$retrieve->departure_date == $request->departure_date &&
            $retrieve->arrival_date == $request->arrival_date && $retrieve->departure_km == $request->departure_km &&
            $retrieve->arrival_km == $request->arrival_km && $retrieve->weight_no_load == $request->weight_no_load &&
            $retrieve->weight_on_load == $request->weight_on_load && $retrieve->return_reason == $request->return_reason)
        {

            return back()->withErrors(['error'=>'You have no changes to be applied to this Retrieve']);
        }


        $duplicate = Retrieve::where('job_id',$request->job_id)->where('vehicle_id',$request->vehicle_id)
                    ->where('driver_id',$request->driver_id)
                    ->where('return_number', $request->return_number)->where('return_date', $request->return_date)
                    ->where('departure_date',$request->departure_date)->where('arrival_date',$request->arrival_date)
                    ->where('departure_km',$request->departure_km)->where('arrival_km',$request->arrival_km)
                    ->where('weight_no_load',$request->weight_no_load)->where('weight_on_load',$request->weight_on_load)
                    ->where('return_reason',$request->return_reason)->first();

        if($duplicate){
            return back()->withErrors(['error'=> 'You already added this Retrieve before.']);
        }
        $retrieve->job_id = $request->job_id;
        $retrieve->vehicle_id = $request->vehicle_id;
        $retrieve->driver_id = $request->driver_id;
        $retrieve->return_number = $request->return_number;
        $retrieve->return_date = $request->return_date;
        $retrieve->departure_date = $request->departure_date;
        $retrieve->arrival_date = $request->arrival_date;
        $retrieve->departure_km = $request->departure_km;
        $retrieve->arrival_km = $request->arrival_km;
        $retrieve->weight_no_load = $request->weight_no_load;
        $retrieve->weight_on_load = $request->weight_on_load;
        $retrieve->return_reason = $request->return_reason;
        $retrieve->vehicle_name = $request->vehicle_name;
        $retrieve->driver_name = $request->driver_name;
        $retrieve->updated_by= auth()->user()->id;

        if($retrieve->save()){
            return redirect(route('retrieves.index'))->with(['success_msg'=>"Retrieve has been updated"]);
        }

        return back()->withErrors(["error"=>"Failed To Update Retrieve"])->withInput();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
        $retrieve=Retrieve::findOrFail($id);

        if($retrieve->delete())
        {
            return back()->with('success_msg','Retrieve has been deleted successfully');
        }
        return back()->withErrors(['error'=>'Failed to delete Retrieve']);
    }
}
