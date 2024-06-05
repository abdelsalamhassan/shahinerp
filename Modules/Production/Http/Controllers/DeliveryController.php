<?php

namespace Modules\Production\Http\Controllers;

use App\InventoryProject;
use App\Models\Store3\BoardOut;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalOut;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\ForemenLog;
use Modules\Production\Entities\PieceLog;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\QcStatus;
use Modules\Vms\Entities\Vehicle;
use Modules\Vms\Entities\VehicleDriver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\Status;
use PhpParser\Node\Stmt\TryCatch;

class DeliveryController extends Controller
{

    public function index()
    {
        if ((!Auth::user()->hasPermission('Delivery', 'Read')) || (!Auth::user()->hasPermission('Delivery', 'Create'))) {
            abort(403);
        }
        $pageTitle  = __('production::production.deliveries');
        $job        = Job::get();
        $vechiles   = Vehicle::get();
        $drivers    = VehicleDriver::get();
        $deliveries =  Delivery::with('vehicle','vehicleDriver')->get();

        return view('production::deliveries.index' , compact('pageTitle' , 'deliveries' , 'vechiles', 'drivers' , 'job'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Create')) {
            abort(403);
        }
        $request->validate([
            'delivery_date'        => 'required|date|before_or_equal:today',
            'delivery_note_number' => 'required|integer',
            'job_id'               => 'required|integer|exists:jobs,id',
            'vehicle_id'           => 'nullable|required_without:vehicle_name|integer|exists:vehicles,id',
            'vehicle_name'         => 'nullable|required_without:vehicle_id|string',
            'driver_id'            => 'nullable|required_without:driver_name|integer|exists:vehicle_drivers,id',
            'driver_name'          => 'nullable|required_without:driver_id|string',
            'departure_date'       => 'date|before_or_equal:now',
            'departure_km'         =>  $request->vehicle_id ? 'required|integer' : 'nullable',
            'delivery_note_file'   => 'required|file',
            'notes'                => 'nullable|string',
            'weight_noload'        => 'required|numeric|min:1' ,
            'weight_onload'        => 'required|numeric|min:1|gt:weight_noload'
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
            'departure_km'         => $request->departure_km,
            'delivery_note_file'   => $filePath ,
            'notes'                => $request->notes,
            'weight_onload'        => $request->weight_onload,
            'weight_noload'        => $request->weight_noload,
            'vehicle_name'       =>  $request->vehicle_name,
            'driver_name'        => $request->driver_name,
            'created_by'           => Auth::id()
        ]);

        if(!$delivery){
            return back()->withErrors(['error'=>'Failed to insert delivery']);
        }else{
            return to_route('deliveries.show',$delivery->id);
            // return back()->with(['success_msg'=>'Delivery has been created successfully']);
        }

    }

    public function edit($id)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Update')) {
            abort(403);
        }

        $pageTitle  =  __('production::production.Edit Delivery');
        $deliveries = Delivery::findOrFail($id);
        $vechiles   = Vehicle::get();
        $drivers    = VehicleDriver::get();
        $job        = Job::get();

        if($deliveries->saved_at){
            return redirect(route('deliveries.index'))->withErrors(['error'=>'Cannot edit saved delivery']);
        }

        return view('production::deliveries.edit' , compact('pageTitle' , 'deliveries' , 'vechiles' , 'drivers' , 'job'));
    }

    public function show(Delivery $delivery)
    {
        if ((!Auth::user()->hasPermission('Delivery Items', 'Read')) || (!Auth::user()->hasPermission('Delivery Items', 'Create'))) {
            abort(403);
        }
        $pageTitle = 'Delivery Items';
        $packings = Packing::whereNotNull('saved_at')
            ->where('is_shipping', 1)
            ->where('job_id', $delivery->job_id)
            ->doesntHave('deliveries')
            ->with('pieces', 'metalItems', 'nonMetalItems', 'sandwichPanels')
            ->get();

        $delivery->load('packing.pieces');
//      $invProj = InventoryProject::where('project_number',str_replace(' ','', $delivery->packing()->first()->job->contract->Name))->first();
        $invProj = InventoryProject::where('project_number',str_replace(' ','', $delivery->job->contract->Name))->first();

        $deliveryPieces = Piece::whereHas('packing.deliveries', function ($q) use ($delivery) {
            $q->where('delivery_id', $delivery->id);
        })->with(['mark'])->groupBy('mark_id')
            ->select('mark_id', DB::raw('count(*) as total'), DB::raw('GROUP_CONCAT(packings.packing_barcode SEPARATOR \',\') as packing_barcodes'))
            ->join('packing_pieces', 'pieces.id', '=', 'packing_pieces.piece_id')
            ->join('packings', 'packing_pieces.packing_id', '=', 'packings.id')
            ->get();



        $total_delivery_pieces_weight = $deliveryPieces->sum(function ($piece) {
            return $piece->total * $piece->mark->weight;
        });

        $accessories = Packing::with(['metalItems.product', 'nonMetalItems.product', 'sandwichPanels.product'])
            ->whereHas('deliveries', function ($query) use ($delivery) {
                $query->where('delivery_id', $delivery->id);
            })->get();

        $groupedMetalAndNonMetalItems = collect([]);
        $groupedSandwichPanels = collect([]);
        foreach ($accessories as $packing) {
            $metalItems = $packing->metalItems ?? collect([]);
            $nonMetalItems = $packing->nonMetalItems ?? collect([]);
            $sandwichPanels = $packing->sandwichPanels ?? collect([]);

            $groupedMetalAndNonMetalItemsForPacking = $metalItems->groupBy(function ($item) {
                return $item->product->id;
            })->map(function ($items) {
                $totalCount = $items->sum('count_of_pro');
                $totalWeight = $items->sum(function ($item) {
                    return $item->count_of_pro * $item->product->weight;
                });
                $itemDescription = $items->first()->product->description;
                $type = 'Metal';

                return [
                    'total_count_of_pro' => $totalCount,
                    'item_description' => $itemDescription,
                    'item_weight' => $totalWeight,
                    'type' => $type,
                ];
            })->concat(
                $nonMetalItems->groupBy(function ($item) {
                    return $item->product->id;
                })->map(function ($items) {
                    $totalCount = $items->sum('count_of_pro');
                    $totalWeight = $items->sum(function ($item) {
                        return $item->count_of_pro * $item->product->weight;
                    });
                    $itemDescription = $items->first()->product->description;
                    $type = 'Non Metal';

                    return [
                        'total_count_of_pro' => $totalCount,
                        'item_description' => $itemDescription,
                        'item_weight' => $totalWeight,
                        'type' => $type,
                    ];
                })
            );

            $groupedSandwichPanelsForPacking = $sandwichPanels->groupBy(function ($sandwichPanel) {
                return $sandwichPanel->product->id;
            })->map(function ($items) {
                $totalCount = $items->sum('count_of_pro');
                $totalWeight = $items->sum(function ($item) {
                    return $item->count_of_pro * $item->product->weight;
                });
                $itemDescription = $items->first()->product->title_ar;
                return [
                    'total_count_of_pro' => $totalCount,
                    'item_description' => $itemDescription,
                    'item_weight' => $totalWeight,
                ];
            });

            // Concatenate the grouped items into their respective collections
            $groupedMetalAndNonMetalItems = $groupedMetalAndNonMetalItems->concat($groupedMetalAndNonMetalItemsForPacking);
            $groupedSandwichPanels = $groupedSandwichPanels->concat($groupedSandwichPanelsForPacking);
        }

        return view('production::deliveries.show', compact('pageTitle', 'delivery', 'packings', 'deliveryPieces', 'accessories',
            'total_delivery_pieces_weight','groupedMetalAndNonMetalItems','groupedSandwichPanels'));
    }

    public function addPackingDelivery(Request $request, Delivery $delivery)
    {
        if ((!Auth::user()->hasPermission('Delivery Packing', 'Read')) || (!Auth::user()->hasPermission('Delivery Packing', 'Create'))) {
            abort(403);
        }
        $request->validate([
            'packing_id'           => 'required|integer|exists:packings,id',
        ]);
        $packing = Packing::whereNotNull('saved_at')->where('is_shipping',1)->where('job_id',$delivery->job_id)->doesntHave('deliveries')->find($request->packing_id);
        if(!$packing){
            return back()->withErrors(['error'=>'Invalid packing']);
        }
        // Check if same packing with same delivery exist
        $packing_exists = DB::table('delivery_packing')->where('packing_id' , $request->packing_id)->where('delivery_id' , $delivery->id)->whereNull('deleted_at')->count();
        if($delivery->saved_at){
            return back()->withErrors(['error'=>'Can Not Add Packing For This Delivered , It Is Already Saved']);
        }

        // Pieces That Belong To This Packing and Finished From Shipping
        $packingPieces = Piece::whereHas('packing' , function ($query) use ($request){
            $query->where('packing_id' , $request->packing_id);
        })->where('status_id' , 9)->get();

        $invProj = InventoryProject::where('project_number',str_replace(' ','', $packing->job->contract->Name))->first();
        $metals = MetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->whereHas('packings' ,function ($query) use ($request){
            $query->where('packing_id' , $request->packing_id);
        })->has('product')->with(['product'])->latest()->get();
        $nonMetals = NonMetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->whereHas('packings' ,function ($query) use ($request){
            $query->where('packing_id' , $request->packing_id);
        })->has('product')->with(['product'])->latest()->get();
        $sandwiches = BoardOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->whereHas('packings' ,function ($query) use ($request){
            $query->where('packing_id' , $request->packing_id);
        })->has('product')->with(['product'])->latest()->get();

        if($packing_exists) {
            return back()->withErrors(['error'=>'Packing Already Exist']);
        }else{
            DB::beginTransaction();
            try {
                foreach ($packingPieces as $piece)
                {
                    $piece->delivery_date     = date('Y-m-d H:i:s');//Carbon::now()->toDateTimeString();
                    $piece->delivery_by       = Auth()->id();
                    $piece->save();
                }
                $delivery->packing()->attach($request->packing_id);
//                    foreach ($packingPieces as $piece)
//                    {
//                        ForemenLog::create([
//                            'item_id' => $piece->id,
//                            'item_type' => 'Piece',
//                            'status' => 'Delivery',
//                            'foremen_id' => Auth::id(),
//                        ]);
//                    }

                foreach ($metals as $metal)
                {
                    ForemenLog::create([
                        'item_id' => $metal->id,
                        'item_type' => 'Accessory Metal',
                        'status' => 'Delivery',
                        'foremen_id' => Auth::id(),
                    ]);
                }

                foreach ($nonMetals as $nonMetal)
                {
                    ForemenLog::create([
                        'item_id' => $nonMetal->id,
                        'item_type' => 'Accessory Non Metal',
                        'status' => 'Delivery',
                        'foremen_id' => Auth::id(),
                    ]);
                }

                foreach ($sandwiches as $sandwich)
                {
                    ForemenLog::create([
                        'item_id' => $sandwich->id,
                        'item_type' => 'SandwichPanel',
                        'status' => 'Delivery',
                        'foremen_id' => Auth::id(),
                    ]);
                }

                DB::commit();
                return back()->with(['success_msg'=>'Packing have been added to delivery successfully']);
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error'=>'Failed To Add Packing For This Delivery'])->withInput();
            }
        }
     /*   $request->validate([
            'packing_barcode' => 'required|exists:packings,packing_barcode'
        ]);

        $data = [
            'success' => true,
            'message' => "Data has been updated successfully",
        ];
        $packing_id = Packing::where('packing_barcode', $request->packing_barcode)->first()->id;
        $packing = Packing::whereNotNull('saved_at')
            ->where('is_shipping', 1)
            ->where('job_id', $delivery->job_id)
            ->whereDoesntHave('deliveries')
            ->where('packing_barcode', $request->packing_barcode)
            ->first();

        if (!$packing) {
            return response()->json(['message' => 'Already Added To This Delivery Or To Another Delivery'], 422);
        }
        $packing_exists = DB::table('delivery_packing')->where('packing_id' , $packing_id)
            ->where('delivery_id' , $delivery->id)->whereNull('deleted_at')->count();

        if ($delivery->saved_at) {
            return response()->json(['message' => 'Cannot add packing to saved delivery'], 422);
        }

        // Pieces That Belong To This Packing and Finished From Shipping
        $packingPieces = Piece::whereHas('packing' , function ($query) use ($packing_id){
            $query->where('packing_id' , $packing_id);
        })->where('status_id' , 9)->get();

        if ($packing_exists) {
            return response()->json(['message' => 'Packing already exists for this delivery'], 422);
        }
        else{
            try {
                DB::beginTransaction();

                $invProj = InventoryProject::where('project_number', str_replace(' ', '', $packing->job->contract->Name))->first();

                $metals = MetalOut::where('project_number', $invProj->id)->where('count_of_pro', '>', 0)->whereHas('packings', function ($query) use ($packing_id) {
                        $query->where('packing_id', $packing_id);
                    })
                    ->has('product')->with(['product'])->latest()->get();

                $nonMetals = NonMetalOut::where('project_number', $invProj->id)->where('count_of_pro', '>', 0)->whereHas('packings', function ($query) use ($packing_id) {
                        $query->where('packing_id', $packing_id);
                    })
                    ->has('product')->with(['product'])->latest()->get();

                $sandwiches = BoardOut::where('project_number', $invProj->id)->where('count_of_pro', '>', 0)->whereHas('packings', function ($query) use ($packing_id) {
                        $query->where('packing_id', $packing_id);
                    })
                    ->has('product')->with(['product'])->latest()->get();

                foreach ($packingPieces as $piece) {
                    $piece->delivery_date = date('Y-m-d H:i:s');
                    $piece->delivery_by = Auth()->id();
                    $piece->save();
                }

                $delivery->packing()->attach($packing_id);

                foreach ($metals as $metal) {
                    ForemenLog::create([
                        'item_id' => $metal->id,
                        'item_type' => 'Accessory Metal',
                        'status' => 'Delivery',
                        'foremen_id' => Auth::id(),
                    ]);
                }

                foreach ($nonMetals as $nonMetal) {
                    ForemenLog::create([
                        'item_id' => $nonMetal->id,
                        'item_type' => 'Accessory Non Metal',
                        'status' => 'Delivery',
                        'foremen_id' => Auth::id(),
                    ]);
                }

                foreach ($sandwiches as $sandwich) {
                    ForemenLog::create([
                        'item_id' => $sandwich->id,
                        'item_type' => 'SandwichPanel',
                        'status' => 'Delivery',
                        'foremen_id' => Auth::id(),
                    ]);
                }

                DB::commit();
                return response()->json($data);
            } catch (Exception $e) {
                DB::rollBack();
                $data['message'] = 'Failed to add packing for this delivery';
                return response()->json($data, 500);
            }
        }*/

    }


    // delete packing from delivery
    public function deletePacking(Delivery $delivery ,Packing $packing )
    {
        if ((!Auth::user()->hasPermission('Delivery Packing', 'Delete'))) {
            abort(403);
        }
        if($delivery->saved_at){
            return redirect(route('deliveries.packingItems'))->withErrors(['error'=>'Cannot delete saved delivery']);
        }
//        if($packing->created_by!=Auth()->id()){
//            return back()->withErrors(['error'=>' you Cannot delete this packing']);
//        }
        $packingPieces = Piece::whereHas('packing' , function ($query) use ($packing){
            $query->where('packing_id' , $packing->id);
        })->where('status_id' , 9)->get();

            DB::beginTransaction();
            try {
                foreach ($packing->pieces as $piece)
                {
                    $piecehistory                      = new PieceLog();
                    $piecehistory ->loggable_id        = $piece->id;
                    $piecehistory ->loggable_type      = 'Piece';
                    $piecehistory ->action_type        = "Piece Deleted From Delivery List ";
                    $piecehistory ->action_description = "Piece Deleted From Delivery List";
                    $piecehistory ->action_date        = Carbon::now()->toDateTimeString();
                    $piecehistory ->additional_data    = json_encode( $piece);
                    $piecehistory ->user_id            = Auth::id();
                    $piecehistory ->save();
                }
                if ($packing->delivery_qc_status_id != 2)
                {
                    foreach ($packingPieces as $piece)
                    {
                        $piece->delivery_date          = null;
                        $piece->delivery_by            = null;
                        $piece->delivery_qc_status_id  = null;
                        $piece->save();
                    }
                }

                $delivery->packing()->updateExistingPivot($packing->id, ['deleted_at'=>Carbon::now()->toDateTimeString()]);

                $packing->update([ 'delivery_qc_status_id' => null]);
                DB::commit();
                return back()->with(['success_msg'=>"Packing has been deleted successfully from this delivery"]);
            } catch (Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error'=>'Failed To Delete Packing From This Delivery'])->withInput();
            }

    }

    // Show Packing Details Pieces and Accessories and SandwichPanel
    public function packingItems(Delivery $delivery ,Packing $packing)
    {
        if (!Auth::user()->hasPermission('Delivery Packing ', 'Update')) {
            abort(403);
        }
        $pageTitle = 'Packing Items';
        $packing->load('pieces','metalItems.product','nonMetalItems.product','sandwichPanels.product');
        $accesories =  $packing->metalItems->merge($packing->nonMetalItems);
        $qc_statuses = QcStatus::all();
        return view('production::deliveries.packingItems',compact('pageTitle' ,'packing','delivery','accesories','qc_statuses'));
    }

    public function editArrival($id)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Update')) {
            abort(403);
        }

        $pageTitle  = __('production::production.Edit Arrival');
        $deliveries = Delivery::findOrFail($id);
        // if($deliveries->saved_at){
        //     return redirect(route('deliveries.index'))->withErrors(['error'=>'Cannot edit saved delivery']);
        // }

        return view('production::deliveries.editArrival' , compact('pageTitle' , 'deliveries' ));
    }

    public function update(Request $request,Delivery $deliveries)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Update')) {
            abort(403);
        }
        if($deliveries->saved_at){
            return redirect(route('deliveries.index'))->withErrors(['error'=>'Cannot edit saved delivery']);
        }

        if($deliveries->created_by!=Auth()->id())
        {
            return back()->withErrors(['error'=>'You cannot update this delivery']);
        }

        $request->validate([
            'delivery_date'        => 'required|date',
            'delivery_note_number' => 'required|integer',
            'job_id'               => 'required|integer|exists:jobs,id',
            'vehicle_id'           => 'required|integer|exists:vehicles,id',
            'driver_id'            => 'required|integer|exists:vehicle_drivers,id',
            'departure_date'       => 'required|date',
            'departure_km'         => 'required|integer',

            'notes'                => 'nullable|string',
            'weight_noload'        => 'required|numeric|min:1' ,
            'weight_onload'        => 'required|numeric|min:1|gt:weight_noload'
        ]);

        $deliveries->delivery_date          = $request->delivery_date;
        $deliveries->delivery_note_number   = $request->delivery_note_number;
        $deliveries->departure_date         = $request->departure_date;
        $deliveries->job_id                 = $request->job_id;
        $deliveries->vehicle_id             = $request->vehicle_id;
        $deliveries->driver_id              = $request->driver_id;
        $deliveries->departure_km           = $request->departure_km;
        $deliveries->notes                  = $request->notes;
        $deliveries->weight_onload          = $request->weight_onload;
        $deliveries->weight_noload          = $request->weight_noload;
        if($deliveries->save())
        {

            return redirect(route('deliveries.index'))->with(['success_msg'=>'Delivering has been updated successfully']);
        }

        return back()->withErrors(['error'=>'Failed to update delivery']);
    }

    public function updateArrival(Request $request,Delivery $deliveries)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Update')) {
            abort(403);
        }

        if($deliveries->created_by!=Auth()->id())
        {
            return back()->withErrors(['error'=>'You cannot update this delivery']);
        }

        $request->validate([
            'arrival_date'         => 'required|date|after:'.$deliveries->departure_date,
            'arrival_km'           => 'required|integer|min:'.($deliveries->departure_km+1)
        ]);
        $deliveries->arrival_date  = $request->arrival_date;
        $deliveries->arrival_km    = $request->arrival_km;
        if($deliveries->save())
        {
            return redirect(route('deliveries.index'))->with(['success_msg'=>'Delivering has been updated successfully']);
        }

        return back()->withErrors(['error'=>'Failed to update delivery']);
    }

    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Delete')) {
            abort(403);
        }
        $deliveries=Delivery::findorFail($id);
        if($deliveries->saved_at){
            return redirect(route('deliveries.index'))->withErrors(['error'=>'Cannot delete saved delivery']);
        }

        if($deliveries->delete()){
            return back()->with(['success_msg'=>"Delivering has been deleted success"]);
        }
        return back()->withErrors(['error'=>'Failed to delete this delivery']);
    }

    public function downloadFile(Delivery $fileName)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Read')) {
            abort(403);
        }
        return Storage::download($fileName->delivery_note_file);
    }
    //////////////////////////////////////////////////////////////////////
    public function printDelivery(Delivery $delivery)
    {
        if (!Auth::user()->hasPermission('Delivery', 'Read')) {
            abort(403);
        }
       $deliveryPieces = Piece::where('delivery_qc_status_id','=',1)->get();
       $pieces = Piece::whereHas('deliveries', function ($q) use ($delivery) {
       $q->where('delivery_id', $delivery->id);
       })->with('mark.building', 'mark.profileName', 'mark.profileSize' ,'deliveryQcInspector', 'deliveryUser')
        ->select(DB::raw('count(*) as piece_count, mark_id , delivery_qc_by , delivery_by'))->groupBy('mark_id')
        ->get();



        return view('production::deliveries.printDelivery' , compact('delivery' , 'pieces'));

    }
    //////////////////////////////////////////////////////////////////////
    public function saveDelivery(Request $request ,  Delivery $delivery)
    {
        if (!Auth::user()->hasPermission('Delivery Save', 'Create')) {
            abort(403);
        }
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        //check column value
        if($delivery->saved_at){
            return back()->withErrors(['error'=>'Delivery has been saved before']);
        }else if(count($delivery->packing) == 0){
            return back()->withErrors(['error'=>'Cannot save empty delivery']);
        }

//        if($delivery->created_by!=Auth()->id()){
//            return back()->withErrors(['error'=>'You cannot save this delivery']);
//        }

        // if($delivery->packing()->whereHas('pieces',function($query){
        //     $query->where('delivery_qc_status_id','!=',1)->orWhereNull('delivery_qc_status_id');
        // })->count())  //check column delivery_qc_status_id and get the count
        // {
        //     return back()->withErrors(['error'=>'Packing Pieces Must Be Accepted To Save Delivery']);
        // }
        if( $delivery->packing()->where('delivery_qc_status_id','=',1)->count() != $delivery->packing()->count()) //check column delivery_qc_status_id and get the count
        {
            return back()->withErrors(['error'=>'Packing Pieces Must Be Accepted To Save Delivery']);
        }
//        if($delivery->packing()->whereHas('metalItems',function($query){
//            $query->where('qc_status_id','!=',1)->orWhereNull('accessory_qc_check_by');
//        })->count())  //check column delivery_qc_status_id and get the count
//        {
//            return back()->withErrors(['error'=>'Packing Accessory Items must be accepted by QC to save delivery']);
//        }
//        if($delivery->packing()->whereHas('nonMetalItems',function($query){
//            $query->where('qc_status_id','!=',1)->orWhereNull('accessory_qc_check_by');
//        })->count())
//            //check column delivery_qc_status_id and get the count
//        {
//            return back()->withErrors(['error'=>'Packing Accessory Items  must be accepted by QC to save delivery']);
//        }

        $dvPieces = Piece::whereHas('packing' , function ($query) use($delivery){
           $query->whereHas('deliveries' , function ($query2) use($delivery){
               $query2->where('delivery_id' , $delivery->id);
           }) ;
        })->with('mark')->get();

        DB::beginTransaction();
        try {

            $delivery->notes            = $request->notes;
            $delivery->saved_at         = date('Y-m-d H:i:s');//Carbon::now()->toDateTimeString();
            $delivery->saved_by         = Auth()->id();
            $delivery->expected_weight  = $dvPieces->sum('mark.weight'); // sum collections of pieces weight use collection function (sum)
            $delivery->save();
            Piece::whereHas('packing' , function ($query) use($delivery){
                $query->whereHas('deliveries' , function ($query2) use($delivery){
                    $query2->where('delivery_id' , $delivery->id);
                }) ;
            })->update(['status_id' => Status::where('name','Delivered')->first()->id]);

                foreach ($dvPieces as $piece)
                {
                    ForemenLog::create([
                        'item_id' => $piece->id,
                        'item_type' => 'Piece',
                        'status' => 'Delivered',
                        'foremen_id' => Auth::id(),
                    ]);
                    PieceLog::create([
                        'loggable_id' =>  $piece->id,
                        'loggable_type' => 'Piece',
                        'action_type' => 'Finish Delivery Piece',
                        'action_description' => 'Finish Delivery Piece',
                        'action_date' => Carbon::now()->toDateTimeString(),
                        'additional_data' =>json_encode($piece),
                        'user_id' => Auth::id(),
                    ]);
                }
            DB::commit();
            return back()->with(['success_msg'=>'Delivery has been saved successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error'=>'Unexpected Error Contact System Admin'])->withInput();
        }

    }

    public function packingDetails(Packing $packing)
    {
        if (!Auth::user()->hasPermission('Packing Details', 'Read')) {
            abort(403);
        }
        $pageTitle  = __('Packing Details');
        return view('production::deliveries.packingDetailsScan',compact('pageTitle'));
    }

    public function packingDetailsScan(Packing $packing,request $request)
    {
        if (!Auth::user()->hasPermission('Packing Details', 'Create')) {
            abort(403);
        }
        $request->validate([
            'packing_barcode' => 'required|exists:packings,packing_barcode'
        ]);
        $data = [
            'success'   => true,
            'message'   => "Data Has been retrieved successfully",
        ];
        $pieces = Piece::whereHas('packing', function ($query) use ($request) {
            $query->where('packing_barcode', $request->packing_barcode);
        })->select('pieces.barcode', 'piece_marks.name', 'piece_marks.weight', 'piece_marks.area', 'profile_names.name as profile_name', 'profile_sizes.name as profile_size')
            ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
            ->join('profile_names', 'piece_marks.profile_name_id', '=', 'profile_names.id')
            ->join('profile_sizes', 'piece_marks.profile_size_id', '=', 'profile_sizes.id');
        $data['pieces'] = $pieces->get();
        return response()->json($data);
    }



}
