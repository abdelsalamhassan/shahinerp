<?php

namespace Modules\Production\Http\Controllers;

use App\InventoryProject;
use App\Models\Store3\BoardContent;
use App\Models\Store4\MetalContent;
use App\Models\Store4\NonMetalContent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel as Excel;
use Modules\Production\Entities\ForemenLog;
use Modules\production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Retrieve;
use Modules\Management\Entities\User;
use Modules\Production\Entities\Status;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Sum;
use \PhpOffice\PhpSpreadsheet\Shared\Date;
use Modules\Production\Entities\QcStatus;
use function Symfony\Component\HttpFoundation\Session\Storage\Handler\convertStringToInt;


class RetrievesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Return', 'Read')) {
            abort(403);
        }
        $pageTitle = __('production::production.retrieves');
        $jobs = Job::with('contract.customer')->latest()->get();
        $vehicles = Vehicle::all();
        $vehicle_drivers = VehicleDriver::all();
        $retrieves = Retrieve::with('job.contract.customer', 'user', 'piecesRetrieves.piece.mark')->latest()->get();

        return view('production::retrieves.index', compact('pageTitle', 'jobs',
            'vehicles', 'vehicle_drivers', 'retrieves'));
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Return', 'Create')) {
            abort(403);
        }
        $request->validate([
            'job_id'        => 'required|exists:jobs,id',
            'vehicle_id'    => 'required|exists:vehicles,id',
            'driver_id'     => 'required|exists:vehicle_drivers,id',

           'retrieve_file_name' => 'required|file|mimetypes:image/png,image/jpeg,application/pdf|max:1024',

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
            return back()->withErrors(['error_msg'=>__('production::production.Failed To Store Retrieve File')]);
        }

        $duplicate = Retrieve::where([
            ['return_number', $request->return_number]
            ])->first();

        if($duplicate){
            return back()->withErrors(['error'=>__('production::production.You already added this retrieve before')]);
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
            return back()->with(['success_msg' => __('production::production.Retrieve has been created successfully')]);
        }else{
            return back()->withErrors(['msg' => __('production::production.Failed to create Retrieve')]);
        }
    }

    public function downloadFile(Retrieve $file)
    {
        if (!Auth::user()->hasPermission('Return', 'Read')) {
            abort(403);
        }
        $path = storage_path('app/'.$file->file_path,$file->retrieve_file_name);

        return response()->download($path);

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Retrieve $retrieve)
    {
        if (!Auth::user()->hasPermission('Return', 'Update')) {
            abort(403);
        }
        if($retrieve->saved_at){
            return back()->with(["error" => __('production::production.Can not Edit saved Retrieve')]);
        }
        $pageTitle = __('production::production.retrieves');
        $jobs = Job::with('contract.customer')->latest()->get();
        $vehicles = Vehicle::all();
        $vehicle_drivers = VehicleDriver::all();
        return view('production::retrieves.edit', compact(['pageTitle', 'jobs', 'vehicles', 'vehicle_drivers', 'retrieve']));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Retrieve $retrieve)
    {
        if (!Auth::user()->hasPermission('Return', 'Update')) {
            abort(403);
        }

        if($retrieve->saved_at){
            return back()->with(["error" => __('production::production.Can not update saved Retrieve')]);
        }

        if($retrieve->created_by!=Auth::id()){
            return back()->with(["error" => __('production::production.you can not Update this Retrieve')]);
        }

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
            $retrieve->return_date == $request->return_date && $retrieve->departure_date == $request->departure_date &&
            $retrieve->arrival_date == $request->arrival_date && $retrieve->departure_km == $request->departure_km &&
            $retrieve->arrival_km == $request->arrival_km && $retrieve->weight_no_load == $request->weight_no_load &&
            $retrieve->weight_on_load == $request->weight_on_load && $retrieve->return_reason == $request->return_reason)
        {

            return back()->withErrors(['error' => __('production::production.You have no changes to be applied to this Retrieve')]);
        }


        $duplicate = Retrieve::where('job_id', $request->job_id)->where('vehicle_id', $request->vehicle_id)
            ->where('driver_id', $request->driver_id)
            ->where('return_number', $request->return_number)->where('return_date', $request->return_date)
            ->where('departure_date', $request->departure_date)->where('arrival_date', $request->arrival_date)
            ->where('departure_km', $request->departure_km)->where('arrival_km', $request->arrival_km)
            ->where('weight_no_load', $request->weight_no_load)->where('weight_on_load', $request->weight_on_load)
            ->where('return_reason', $request->return_reason)->first();

        if($duplicate){
            return back()->withErrors(['error'=> __('production::production.You already added this Retrieve before')]);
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
        $retrieve->updated_by = auth()->user()->id;

        if($retrieve->save()){
            return redirect(route('retrieves.index'))->with(['success_msg'=>__('production::production.Retrieve has been updated successfully')]);
        }

        return back()->withErrors(["error" => __('production::production.Failed To Update Retrieve')])->withInput();
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Retrieve $retrieve)
    {
        if (!Auth::user()->hasPermission('Return', 'Delete')) {
            abort(403);
        }
        if($retrieve->saved_at){
            return back()->with(["error" => __('production::production.Can not Delete Saved Retrieve')]);
        }
        if ($retrieve->created_by != Auth::id()) {
            return back()->with(["error" => __('production::production.Can not Delete this Retrieve')]);
        }

        if($retrieve->delete())
        {
            return back()->with('success_msg',__('production::production.Retrieve has been deleted successfully'));
        }
        return back()->withErrors(['error' => __('production::production.Failed to delete Retrieve')]);
    }

    public function completedSaved(Request $request, Retrieve $retrieve)
    {

        if (!Auth::user()->hasPermission('Return', 'Create')) {
            abort(403);
        }
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        if($retrieve->created_by!=Auth::id()){
            return back()->with(["error" => __('production::production.You can not delete item that you did not create')]);
        }

        if($retrieve->saved_at){
            return back()->with(["error" => __('production::production.Retrieve has been saved already')]);
        }

        if($retrieve->metalItems()->where(function($query){
            $query->where('qc_status_id','!=',1)->orWhereNull('accessory_qc_check_by');
        })->count())  //check column return_qc_status_id and get the count
        {
            return back()->withErrors(['error'=>__('production::production.Accessory Items must be accepted by QC to save retrieve')]);
        }

        if($retrieve->nonMetalItems()->where(function($query){
            $query->where('qc_status_id','!=',1)->orWhereNull('accessory_qc_check_by');
        })->count())  //check column return_qc_status_id and get the count
        {
            return back()->withErrors(['error'=>__('production::production.Accessory Items  must be accepted by QC to save retrieve')]);
        }

        if($retrieve->sandwichPanels()->where(function($query){
            $query->where('qc_status_id','!=',1)->orWhereNull('item_qc_check_by');
        })->count())  //check column sandwich panel qc status and get the count
        {
            return back()->withErrors(['error'=>__('production::production.Sandwich Panels  must be accepted by QC to save retrieve')]);
        }

        $retrieve->load('piecesRetrieves.piece.mark');
        $pieces = $retrieve->piecesRetrieves()->with('piece.mark')->get();

        if(!$pieces){
            return back()->withErrors(["error" => __('production::production.Can not save retrieve with Empty Pieces')]);
        }

        $inCompleteCount = $pieces->where('piece.return_qc_status_id', '!=', 1)->count();

        if($inCompleteCount){
            return back()->withErrors(["error" => __('production::production.Cannot save retrieve with non accepted pieces')]);
        }

        $retrieve->notes            = $request->notes;
        $retrieve->saved_by         = auth()->user()->id;
        $retrieve->saved_at         = date('Y-m-d H:i:s');
        $retrieve->expected_weight  = $pieces->sum('piece.mark.weight');
        $retrieve->load('piecesRetrieves.piece','metalItems','nonMetalItems','sandwichPanels');

//        $invProj = InventoryProject::where('project_number',str_replace(' ','', $retrieve->job->contract->Name))->first();
//        $metals = NonMetalContent::where('project_number' , $invProj->project_number)->whereHas('retrieves' , function ($query) use($retrieve){
//            $query->where('retrieve_id' , $retrieve->id);
//        })->get();



        foreach ($retrieve->piecesRetrieves as $piece) {
            ForemenLog::create([
                'item_id' => $piece->id,
                'item_type' => 'Piece',
                'status' => 'Retrieve',
                'foremen_id' => Auth::id(),
            ]);
        }

        foreach ($retrieve->metalItems as $metal)
        {
            ForemenLog::create([
                'item_id' => $metal->id,
                'item_type' => 'Accessory Metal',
                'status' => 'Retrieve',
                'foremen_id' => Auth::id(),
            ]);
        }

        foreach ( $retrieve->nonMetalItems as $nonMetal)
        {
            ForemenLog::create([
                'item_id' => $nonMetal->id,
                'item_type' => 'Accessory Non Metal',
                'status' => 'Retrieve',
                'foremen_id' => Auth::id(),
            ]);
        }

        foreach ( $retrieve->sandwichPanels as $sandwich)
        {
            ForemenLog::create([
                'item_id' => $sandwich->id,
                'item_type' => 'SandwichPanel',
                'status' => 'Retrieve',
                'foremen_id' => Auth::id(),
            ]);
        }

        foreach ($retrieve->piecesRetrieves as $pr) {
                $pr->piece->status_id                       = Status::where('name','Preparation')->first()->id;
                $pr->piece->preparation_date                = null;
                $pr->piece->preparation_by                  = null;
                $pr->piece->preparation_qc_status_id        = null;
                $pr->piece->fit_up_date                     = null;
                $pr->piece->fit_up_by                       = null;
                $pr->piece->fit_up_qc_status_id             = null;
                $pr->piece->welding_date                    = null;
                $pr->piece->welding_by                      = null;
                $pr->piece->welding_qc_status_id            = null;
                $pr->piece->galvanize_send_date             = null;
                $pr->piece->galvanize_send_by               = null;
                $pr->piece->galvanize_send_qc_status_id     = null;
                $pr->piece->galvanize_receive_date          = null;
                $pr->piece->galvanize_receive_by            = null;
                $pr->piece->galvanize_receive_qc_status_id  = null;
                $pr->piece->paint_date                      = null;
                $pr->piece->paint_by                        = null;
                $pr->piece->paint_qc_status_id              = null;

                $pr->piece->packing_date                    = null;
                $pr->piece->packing_by                      = null;
                $pr->piece->packing_qc_status_id            = null;

                $pr->piece->storing_in_date                  = null;
                $pr->piece->storing_in_by                    = null;

                $pr->piece->storing_out_date                 = null;
                $pr->piece->storing_out_by                   = null;
                $pr->piece->storing_qc_status_id             = null;

                $pr->piece->shipping_date                   = null;
                $pr->piece->shipping_by                     = null;
                $pr->piece->delivery_date                   = null;
                $pr->piece->delivery_by                     = null;
                $pr->piece->delivery_qc_status_id           = null;

        }
        if(!$retrieve->push())
        {
            return back()->withErrors(["error"=>__('production::production.Failed To Save Retrieve')])->withInput();
        }
        else
        {
            return back()->with(['success_msg' => __('production::production.Retrieve has been Saved successfully')]);
        }
    }

    public function print(Retrieve $retrieve)
    {
        if (!Auth::user()->hasPermission('Return', 'Read')) {
            abort(403);
        }

        if ($retrieve->created_by != Auth::id()) {
            return back()->with(["error" => __('production::production.you Cannot print this Retrieve')]);
        }
        if ($retrieve->saved_at)
        {
            $pageTitle = __('Retrieves');
           // $retrieve->load(['job', 'piecesRetrieves.piece.returnQcInspector', 'piecesRetrieves.piece.returnUser', 'piecesRetrieves.piece.mark']);
            $pieces = Piece::whereHas('piecesRetrieves', function ($q) use ($retrieve) {
                $q->where('retrieve_id', $retrieve->id);
            })->with('mark.building', 'mark.profileName', 'mark.profileSize','returnQcInspector','returnUser')
                ->select(DB::raw('count(*) as piece_count, mark_id,return_by,return_qc_by'))->groupBy('mark_id')
                ->get();
            $sum_total_weight = $retrieve->expected_weight;
            //$totalQTY= $pieces->sum('piece_count');
            // $sum_total_weight =$pieces->sum('piece.mark.weight')*$totalQTY;
            // $sum_total_weight = $retrieve->expected_weight;
            // dd($pieces);
            return view('production::retrieves.print', compact('pageTitle','retrieve','pieces','sum_total_weight'));
        }

        return back()->withErrors(["error" => __('production::production.You Must Save This Retrieve First,Before Printing it')]);
    }
}
