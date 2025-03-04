<?php

namespace Modules\Production\Http\Controllers;

use App\InventoryProject;
use App\Models\Store3\BoardOut;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalOut;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Management\Entities\User;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\ForemenLog;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\PieceLog;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\PiecePart;
use Modules\Production\Entities\PreparedPart;
use Modules\Production\Entities\QcLog;
use Modules\Production\Entities\Zone;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\status;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Illuminate\Support\Facades\Log as ErrorLog;
use Modules\Production\Notifications\UpdatePieceStatusNotification;
use Yajra\DataTables\Facades\DataTables;

class PiecesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Read')) {
            abort(403);
        }
        if($request->ajax()){
            $badgeColors = [
                'label-default',
                'label-primary',
                'label-warning',
                'label-danger',
                'label-success',
                'label-info',
                'label-primary'
            ];
            $qbuilder = Piece::with(['mark.building.zone.job.contract','mark.building.zone.job','mark.building.zone','mark.building','mark.profileName','mark.profileSize','mark.length','mark.parts.buildingPart.profileSize','mark.parts.buildingPart.grade','mark.parts.buildingPart.length', 'status','user','preparationUser','preparationArea','preparationQcInspector','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','packingUser','packingQcInspector','storingInUser','storingOutUser','storingQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);

            if($request->mark_id) {
                $qbuilder->whereHas('mark',function($query)use($request){
                    $query->where('id', $request->mark_id);
                });
            }elseif($request->building_id) {
                $qbuilder->whereHas('mark.building',function($query)use($request){
                    $query->where('id', $request->building_id);
                });
            }else if($request->zone_id) {
                $qbuilder->whereHas('mark.building.zone',function($query)use($request){
                    $query->where('id', $request->zone_id);
                });
            }else if($request->job_id) {
                $qbuilder->whereHas('mark.building.zone.job',function($query)use($request){
                    $query->where('id', $request->job_id);
                });
            }

            if($request->status_id){
                if($request->status_id == 11)
                {
                    $qbuilder->where('preparation_qc_status_id', 2)
                        ->orWhere('fit_up_qc_status_id', 2)
                        ->orWhere('welding_qc_status_id', 2)
                        ->orWhere('galvanize_send_qc_status_id', 2)
                        ->orWhere('galvanize_receive_qc_status_id', 2)
                        ->orWhere('paint_qc_status_id', 2)
                        ->orWhere('packing_qc_status_id', 2)
                        ->orWhere('storing_qc_status_id', 2)
                        ->orWhere('delivery_qc_status_id', 2)
                        ->orWhere('return_qc_status_id', 2);
                }else
                {
                    $qbuilder->where('status_id',$request->status_id);

                }
            }

            if($request->has('revision') && !is_null($request->revision)) {
                $qbuilder->where('pieces.revision', $request->revision);

            }
            $qbuilder->select('pieces.*');
            return DataTables::of($qbuilder)
                ->addIndexColumn()
                ->setRowAttr([
                    'title' => function($piece) {
                        return $piece->mark->name.' - '.$piece->barcode.' - '.$piece->status->name;
                    },
                ])
                ->make(true);
        }else{
            $pageTitle  = "Pieces";
            $jobs       = Job::with('zones.buildings','contract')->latest()->get();
            $statuses = Status::whereNotIn('name', ['storing'])->get();
            $qc_statuses   = QcStatus::all();
            $dataFiles = [];

            return view('production::pieces.index',compact('jobs','pageTitle','dataFiles','statuses','qc_statuses'));
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Create')) {
            abort(403);
        }
        $request->validate([
            'revision_num'     => 'required|integer|min:0',
            'job_id'           => 'required|integer|exists:jobs,id',
            'zone_id'          => 'required|integer|exists:zones,id',
            'building_id'      => 'required|integer|exists:buildings,id',
            'piece_mark_id'    => 'required|integer|exists:piece_marks,id',
            'quantity'         => 'required|integer|min:1'
        ]);
        $piece_mark_exist = PieceMark::with('building.zone.job.contract')->withCount(['pieces'=>function ($q){
            $q->withTrashed();
        }])->find($request->piece_mark_id);

        DB::beginTransaction();
        try {
            $quantity = intval($request->quantity);
            $start = $piece_mark_exist->pieces_count+1;
            for ($i = $start; $i < $start+$quantity; $i++) {
                 Piece::create([
                    'mark_id'   => $piece_mark_exist->id,
                    'revision'  => $request->revision_num,
                    'barcode'       =>str_replace(' ', '',$piece_mark_exist->building->zone->job->contract->Name).
                        '-'.str_replace(' ', '',$piece_mark_exist->building->zone->name).
                        '-'.str_replace(' ', '',$piece_mark_exist->name).
                        '-'.($i),
                    'created_by' => auth()->id(),
                ]);
            }
            DB::commit();

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   => 'Piece Added Successfully',
            ],200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Failed to add piece',
            ],500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($piece)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Update')) {
            abort(403);
        }
        $piece         = Piece::with('mark.building.zone.job')->find($piece);
        if(!$piece){

            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => 'Piece Not Found',
            ],404);
        }
        return response()->json([
            'success'   => true,
            'status'    => 200,
            'data'      => ['piece'=>$piece]
        ],200);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, Piece $piece)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Update')) {
            abort(403);
        }
        $request->validate([
            'revision_num' => 'required|integer|min:0',
            'job_id' => 'required|integer|exists:jobs,id',
            'zone_id' => 'required|integer|exists:zones,id',
            'building_id' => 'required|integer|exists:buildings,id',
            'piece_mark_id' => 'required|integer|exists:piece_marks,id',
        ]);
        $piece_mark_exist = PieceMark::with('building.zone.job.contract')->withCount(['pieces'=>function ($q){
            $q->withTrashed();
        }])->find($request->piece_mark_id);

        if($piece_mark_exist->id!=$piece->mark_id){
            $start = $piece_mark_exist->pieces_count+1;
            $piece->barcode = str_replace(' ', '',$piece_mark_exist->building->zone->job->contract->Name).
                        '-'.str_replace(' ', '',$piece_mark_exist->building->zone->name).
                        '-'.str_replace(' ', '',$piece_mark_exist->name).
                        '-'.($start);
        }
        $piece->mark_id = $piece_mark_exist->id;
        $piece->revision = $request->revision_num;
        $origPiece = $piece->fresh();
        $diffs = array_diff_assoc($piece->getAttributes(), $origPiece->getAttributes());
        $piece->updated_by = auth()->id();
        $updated = empty($diffs) ?: $piece->save();
        if ($updated) {
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   => 'Piece Updated Successfully',
            ],200);
        } else {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => 'Failed To Update Piece',
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Delete')) {
            abort(403);
        }
        $piece     = Piece::findOrFail($id);

        if ($piece->delete()) {

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'message'   => 'Piece has been deleted successfully',
            ],200);
        } else {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => 'Failed To delete Piece',
            ],500);
        }
    }

    public function getPieces(Request $request){
        if (!Auth::user()->hasPermission('Pieces', 'Read')) {
            abort(403);
        }
        $request->validate([
            'piece_id'   => 'required_without:piece_barcode|integer|exists:pieces,id',
            'piece_barcode' => 'required_without:building_id|exists:pieces,barcode'
        ]);
        $data = [
            'success'   => true,
            'message'   => "Data Has been retrieved successfully",
        ];
        $eqBuilder = $request->has('piece_id')?
            Piece::where('id',$request->piece_id)
            :
            Piece::where('barcode',$request->piece_barcode);
        $eqBuilder->with(['mark.building.zone.job.contract','mark.building.zone.job','mark.building.zone','mark.building','mark.profileName','mark.profileSize','mark.length','mark.parts.buildingPart.profileSize','mark.parts.buildingPart.grade','mark.parts.buildingPart.length', 'status','user','preparationUser','preparationArea','preparationQcInspector','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','packingUser','packingQcInspector','storingInUser','storingOutUser','storingQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
        $data['piece'] = $eqBuilder->first();
        return response()->json($data);
    }

    public function completeAction(Request $request)
    {
        $request->validate([
            'id'           => 'required_without:packing_id|integer|exists:pieces',
            'packing_id'   => 'required_without:id|integer|exists:packings,id',
            'status_id'    => 'sometimes|nullable|integer|exists:statuses,id',
            'action'       => [
                'required',
                'string',
                Rule::in(['preparation','fitup', 'welding', 'galvanization_send', 'galvanization_receive', 'shipping', 'paint','packing','storing', 'delivery', 'return'])
            ],
            'area'          => 'sometimes|integer|exists:areas,id'
        ]);
        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];
        $piece      = Piece::with('mark.parts.buildingPart','mark.building.zone.job','parts')->find($request->id);
        if((!Auth::user()->foreman) || !count(Auth::user()->foreman->areas)){
            $data=[
                'success'   => false,
                'message'   => 'User is not a foreman or has no assigned areas'
            ];
        }else{
            DB::beginTransaction();
            try {
                switch ($request->action) {
                    case 'preparation':
                        if (!Auth::user()->hasPermission('Preparation', 'Update')) {
                            abort(403);
                        }
                        $pieceParts = $piece->parts->groupBy('part_id')->all();
                        if (empty($piece->preparation_date)) {
                            if (count($piece->mark->parts)) {
                                foreach ($piece->mark->parts as $part) {
                                    if(isset($pieceParts[$part->part_id]) && count($pieceParts[$part->part_id])==$part->quantity){
                                        continue;
                                    }
                                    $prepared = PreparedPart::where([
                                        'job_id'    => $piece->mark->building->zone->job->id,
                                        'part_id'   => $part->part_id,
                                        ['remaining', '>', 0],
                                    ])->oldest()->get();
                                    $remain = $prepared->sum('remaining');
                                    $qty = $part->quantity;
                                    if(isset($pieceParts[$part->part_id]) && $part->quantity > count($pieceParts[$part->part_id])){
                                        $qty = $part->quantity - count($pieceParts[$part->part_id]);
                                    }
                                    if ($remain < $qty) {
                                        throw new \Exception("Available prepared quantity is not enough(Part: {$part->buildingpart->name}, Qty: {$part->quantity})",663);

                                    } else {
                                        foreach ($prepared as $prepItem) {
                                            if ($qty > 0) {
                                                if ($prepItem->remaining >= $qty) {
                                                    $prepItem->remaining -= $qty;
                                                    for ($i = 1; $i <= $qty; $i++) {
                                                        PiecePart::create([
                                                            'piece_id' => $piece->id,
                                                            'part_id' => $part->part_id,
                                                            'prepared_part_id' => $prepItem->id,
                                                            'created_by' => Auth::id()
                                                        ]);
                                                    }
                                                    $prepItem->save();
                                                    break;
                                                } else {
                                                    for ($i = 1; $i <= $prepItem->remaining; $i++) {
                                                        PiecePart::create([
                                                            'piece_id' => $piece->id,
                                                            'part_id' => $part->part_id,
                                                            'prepared_part_id' => $prepItem->id,
                                                            'created_by' => Auth::id()
                                                        ]);
                                                    }
                                                    $qty -= $prepItem->remaining;
                                                    $prepItem->remaining = 0;
                                                    $prepItem->save();
                                                }
                                            } else {
                                                break;
                                            }
                                        }
                                    }
                                }
                                $piece->preparation_date = Carbon::now()->toDateTimeString();
                                $piece->preparation_by = Auth::id();
                                $piece->preparation_area_id = $request->area??Auth::user()->foreman->areas[0]->id;
                            } else {
                                throw new \Exception('No parts assigned to selected piece mark',663);
                            }
                        } else {
                            throw new \Exception('Preparation operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'fitup':
                        if (!Auth::user()->hasPermission('FitUp', 'Update')) {
                            abort(403);
                        }
                        if (empty($piece->fit_up_date) && $piece->preparation_qc_status_id == 1) {
                            $piece->fit_up_date = Carbon::now()->toDateTimeString();
                            $piece->fit_up_by = Auth::id();
                            $piece->fit_up_area_id = $request->area??Auth::user()->foreman->areas[0]->id;
                        } else {
                            throw new \Exception('Fit-Up operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'welding':
                        if (!Auth::user()->hasPermission('Welding', 'Update')) {
                            abort(403);
                        }
                        if ((empty($piece->welding_date) && $piece->fit_up_qc_status_id == 1) || (empty($piece->welding_date) && !$piece->mark->is_fitup && $piece->preparation_qc_status_id == 1)) {
                            $piece->welding_date = Carbon::now()->toDateTimeString();
                            $piece->welding_by = Auth::id();
                            $piece->welding_area_id = $request->area??Auth::user()->foreman->areas[0]->id;
                        } else {
                            throw new \Exception('Welding operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'galvanization_send':
                        if (!Auth::user()->hasPermission('Send To Galvanization', 'Update')) {
                            abort(403);
                        }
                        if (empty($piece->galvanize_send_date) && $piece->mark->is_galvanized && ($piece->welding_qc_status_id == 1 || ($piece->preparation_qc_status_id == 1 && !$piece->mark->is_fitup))) {
                            $piece->galvanize_send_date = Carbon::now()->toDateTimeString();
                            $piece->galvanize_send_by = Auth::id();
                        } else {
                            throw new \Exception('Galvanization operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'galvanization_receive':
                        if (!Auth::user()->hasPermission('Receive From Galvanization', 'Update')) {
                            abort(403);
                        }
                        if (empty($piece->galvanize_receive_date) && $piece->mark->is_galvanized && $piece->galvanize_send_qc_status_id == 1) {
                            $piece->galvanize_receive_date = Carbon::now()->toDateTimeString();
                            $piece->galvanize_receive_by = Auth::id();
                        } else {
                            throw new \Exception('Galvanization operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'paint':
                        if (!Auth::user()->hasPermission('Painting', 'Update')) {
                            abort(403);
                        }
                        if (empty($piece->paint_date) && $piece->mark->is_painted && (($piece->mark->is_galvanized && $piece->galvanize_receive_qc_status_id == 1) || (($piece->welding_qc_status_id == 1 || ($piece->preparation_qc_status_id == 1 && !$piece->mark->is_fitup)) && !$piece->mark->is_galvanized))) {
                            $piece->paint_date = Carbon::now()->toDateTimeString();
                            $piece->paint_by = Auth::id();
                        } else {
                            throw new \Exception('Paint operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'packing':
                        if (!Auth::user()->hasPermission('Packing', 'Update')) {
                            abort(403);
                        }
                        if (
                            empty($piece->packing_date) &&
                            (
                                ($piece->mark->is_painted && $piece->paint_qc_status_id == 1) ||
                                ($piece->mark->is_galvanized && $piece->galvanize_receive_qc_status_id == 1 && !$piece->mark->is_painted) ||
                                (($piece->welding_qc_date || ($piece->preparation_qc_status_id == 1 && !$piece->mark->is_fitup)) && (!$piece->mark->is_galvanized) && (!$piece->mark->is_painted))
                            )
                        ) {

                            $piece->packing_date = Carbon::now()->toDateTimeString();
                            $piece->packing_by = Auth::id();
                        } else {
                            throw new \Exception('Packing operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'shipping': if (!Auth::user()->hasPermission('Shipping', 'Update')) {
                        abort(403);
                    }
                        $pieces = Piece::whereHas('packing', function ($q) use ($request) {
                            $q->where('packing_id', $request->packing_id)->whereNotNull('saved_at')/*->where('out_qc_check', 1)*/;
                        })->get();
                        $packing = Packing::where('id', $request->packing_id)->first();

                        foreach ($pieces as $piece) {
                            if ($piece->packing_date &&  empty($piece->shipping_date) && !$packing->is_shipping ) {
                                $piece->shipping_date = Carbon::now()->toDateTimeString();
                                $piece->shipping_by = Auth::id();
                                $piece->status_id = Status::where('name', 'Delivery')->first()->id;
                                $piece->save();
                                ForemenLog::create([
                                    'item_id' => $piece->id,
                                    'item_type' => 'Piece',
                                    'status' => 'Shipping Receive',
                                    'foremen_id' => Auth::id(),
                                ]);

                            }
                        }
                        // Get Project and there accessory and sandwich panel to add log for them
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

                        foreach ($metals as $metal)
                        {
                            ForemenLog::create([
                                'item_id' => $metal->id,
                                'item_type' => 'Accessory Metal',
                                'status' => 'Shipping Receive',
                                'foremen_id' => Auth::id(),
                            ]);
                        }
                        foreach ($nonMetals as $nonMetal)
                        {
                            ForemenLog::create([
                                'item_id' => $nonMetal->id,
                                'item_type' => 'Accessory Non Metal',
                                'status' => 'Shipping Receive',
                                'foremen_id' => Auth::id(),
                            ]);
                        }
                        foreach ($sandwiches as $sandwich)
                        {
                            ForemenLog::create([
                                'item_id' => $sandwich->id,
                                'item_type' => 'SandwichPanel',
                                'status' => 'Shipping Receive',
                                'foremen_id' => Auth::id(),
                            ]);
                        }
                        $packing->update([
                            'is_shipping' => 1,
                        ]);
                        break;
                    default:
                        throw new \Exception('Incorrect action performed',663);
                }
                if (!$request->packing_id)
                {
                    $piece->save();
                }
                if ($request->action == 'preparation' || $request->action == 'fitup' || $request->action == 'welding' )
                {
                    ForemenLog::create([
                        'item_id'    => $piece->id,
                        'item_type'  => 'Piece',
                        'status'     => $request->action,
                        'foremen_id' => Auth::id(),
                        'area_id'    => $request->area??Auth::user()->foreman->areas[0]->id
                    ]);
                } elseif ($request->action == 'galvanization_send' || $request->action == 'galvanization_receive' || $request->action == 'paint')
                {
                    ForemenLog::create([
                        'item_id'    => $piece->id,
                        'item_type'  => 'Piece',
                        'status'     => $request->action,
                        'foremen_id' => Auth::id(),
                    ]);
                }
                DB::commit();
                // Define group names based on actions
//                $notificationGroup = [];
//
//                switch ($request->action) {
//                    case 'preparation':
//                        $notificationGroup = ['Preparation QC Engineer']; // Group names for Preparation QC
//                        break;
//                    case 'fitup':
//                        $notificationGroup = ['Fabrication QC Engineer']; // Group names for FitUp QC
//                        break;
//                    case 'welding':
//                        $notificationGroup = ['Welding QC Engineer']; // Group names for Welding QC
//                        break;
//                    case 'galvanization_send':
//                        $notificationGroup = ['Material Send QC Engineer']; // Group names for Galvanization QC
//                        break;
//                    case 'galvanization_receive':
//                        $notificationGroup = ['Material Receiving QC Engineer']; // Group names for Galvanization QC
//                        break;
//                    case 'paint':
//                        $notificationGroup = ['Painting QC Engineer']; // Group names for Painting QC
//                        break;
//                    case 'packing':
//                        $notificationGroup = ['Shipping Receive']; // Group names for Packing QC
//                        break;
//                    case 'shipping':
//                        $notificationGroup = ['Shipping Supervisor']; // Group names for Shipping QC
//                        break;
//                    case 'delivery':
//                        $notificationGroup = ['Delivery QC Engineer']; // Group names for Shipping QC
//                        break;
//                    default:
//                        // No specific group for this action
//                        break;
//                }
                // Add 'QC Manager' to all statuses
//                if (!empty($notificationGroup)) {
//                    $notificationGroup[] = 'QC Manager';
//                }

                // Fetch users from the group(s) and send notifications
//                if (!empty($notificationGroup)) {
//                    $users = User::whereHas('groups', function ($query) use ($notificationGroup) {
//                        $query->whereIn('group_name', $notificationGroup); // Use whereIn for multiple groups
//                    })->get();
//
//                    // Send notification to all users in the group(s)
//                    foreach ($users as $user) {
//                        $user->notify(new UpdatePieceStatusNotification($piece));
//                    }
//                }


            } catch (\Exception $e) {
                DB::rollBack();
                $data['success']= false;
                if($e->getCode()==663){
                    $data['message']= $e->getMessage();
                }else{
                    $data['message']= "Failed to perform action";
                    ErrorLog::error($e->getMessage());
                    ErrorLog::error($e->getFile().' : '.$e->getLine());
                }
            }
        }

        return response()->json($data);
    }

    public function completeQCAction(Request $request)
    {
        $request->validate([
            'id'                => 'required_without:packing_id|integer|exists:pieces',
            'packing_id'        => 'required_without:id|integer|exists:packings,id',
            'status_id'         => 'nullable|integer|exists:statuses,id',
            'action'            => [
                'required',
                'string',
                Rule::in(['preparation','fitup', 'welding', 'galvanization_send', 'galvanization_receive', 'paint','packing','storing', 'delivery', 'return'])
            ],
            'inspection'        => 'required|integer|exists:qc_statuses,id',
            'qc_status_notes'   => 'nullable|string'
        ]);
        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];
        $piece   = Piece::with('mark','parts.preparedPart')->find($request->id);
        $packing = Packing::where('id' , $request->packing_id)->first();
        $pieces  = Piece::whereHas('packing', function ($q) use ($request) {
            $q->where('packing_id',$request->packing_id);
        })->get();
        try {
            switch ($request->action) {
                case 'preparation':
                    if (!Auth::user()->hasPermission('Preparation QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->preparation_date) {
                        $piece->preparation_qc_status_id = $request->inspection;
                        $piece->preparation_qc_note = $request->qc_status_notes;
                        $piece->preparation_qc_date = Carbon::now()->toDateTimeString();
                        $piece->preparation_qc_by = Auth::id();
                        if ($request->inspection == 1) {
                            if ($piece->mark->is_fitup) {
                                $piece->status_id = Status::where('name', 'Fit-Up')->first()->id;
                            } else {
                                if ($piece->mark->is_galvanized) {
                                    $piece->status_id = Status::where('name', 'Galvanization')->first()->id;
                                } else if ($piece->mark->is_painted) {
                                    $piece->status_id = Status::where('name', 'Painting')->first()->id;
                                } else {
                                    $piece->status_id = Status::where('name', 'Packing')->first()->id;
                                }
                            }
                        } else if ($request->inspection == 4) {
                            $piece->preparation_date = null;
                            $piece->preparation_by = null;
                            foreach ($piece->parts as $part) {
                                $part->preparedPart->remaining++;
                                $part->preparedPart->save();
                                $part->delete();
                            }
                        }
                    } else {
                        throw new \Exception('Preparation operation is not complete or incorrect action performed',663);
                    }
                    break;
                case 'fitup':
                    if (!Auth::user()->hasPermission('FitUp QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->fit_up_date) {
                        $piece->fit_up_qc_status_id = $request->inspection;
                        $piece->fit_up_qc_note = $request->qc_status_notes;
                        $piece->fit_up_qc_date = Carbon::now()->toDateTimeString();
                        $piece->fit_up_qc_by = Auth::id();
                        if ($request->inspection == 1) {
                            $piece->status_id = Status::where('name', 'Welding')->first()->id;
                        } else if ($request->inspection == 4) {
                            $piece->fit_up_date = null;
                            $piece->fit_up_by = null;
                        }
                    } else {
                        throw new \Exception('Fit-Up operation is not complete or incorrect action performed',663);
                    }
                    break;
                case 'welding':
                    if (!Auth::user()->hasPermission('Welding QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->welding_date) {
                        $piece->welding_qc_status_id = $request->inspection;
                        $piece->welding_qc_note = $request->qc_status_notes;
                        $piece->welding_qc_date = Carbon::now()->toDateTimeString();
                        $piece->welding_qc_by = Auth::id();
                        if ($request->inspection == 1) {
                            if ($piece->mark->is_galvanized) {
                                $piece->status_id = Status::where('name', 'Galvanization')->first()->id;
                            } else if ($piece->mark->is_painted) {
                                $piece->status_id = Status::where('name', 'Painting')->first()->id;
                            } else {
                                $piece->status_id = Status::where('name', 'Packing')->first()->id;
                            }
                        } else if ($request->inspection == 4) {
                            $piece->welding_date = null;
                            $piece->welding_by = null;
                        }
                    } else {
                        throw new \Exception('Welding operation is not complete or incorrect action performed',663);
                    }
                    break;
                case 'galvanization_send':
                    if (!Auth::user()->hasPermission('Send To Galvanization QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->mark->is_galvanized && $piece->galvanize_send_date) {
                        $piece->galvanize_send_qc_status_id = $request->inspection;
                        $piece->galvanize_send_qc_date = Carbon::now()->toDateTimeString();
                        $piece->galvanize_send_qc_by = Auth::id();
                        $piece->galvanize_send_qc_note = $request->qc_status_notes;
                        if ($request->inspection == 4) {
                            $piece->galvanize_send_date = null;
                            $piece->galvanize_send_by = null;
                        }
                    } else {
                        throw new \Exception('Galvanization operation is already complete or incorrect action performed',663);
                    }
                    break;
                case 'galvanization_receive':
                    if (!Auth::user()->hasPermission('Receive From Galvanization QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->mark->is_galvanized && $piece->galvanize_receive_date) {
                        $piece->galvanize_receive_qc_status_id = $request->inspection;
                        $piece->galvanize_receive_qc_date = Carbon::now()->toDateTimeString();
                        $piece->galvanize_receive_qc_by = Auth::id();
                        $piece->galvanize_receive_qc_note = $request->qc_status_notes;
                        if ($request->inspection == 1) {
                            if ($piece->mark->is_painted) {
                                $piece->status_id = Status::where('name', 'Painting')->first()->id;
                            } else {
                                $piece->status_id = Status::where('name', 'Packing')->first()->id;
                            }
                        } else if ($request->inspection == 4) {
                            $piece->galvanize_receive_date = null;
                            $piece->galvanize_receive_by = null;
                        }
                    } else {
                        throw new \Exception('Galvanization operation is already complete or incorrect action performed',663);
                    }
                    break;
                case 'paint':
                    if (!Auth::user()->hasPermission('Painting QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->mark->is_painted && $piece->paint_date) {
                        $piece->paint_qc_status_id = $request->inspection;
                        $piece->paint_qc_date = Carbon::now()->toDateTimeString();
                        $piece->paint_qc_by = Auth::id();
                        $piece->paint_qc_note = $request->qc_status_notes;
                        if ($request->inspection == 1) {
                            $piece->status_id = Status::where('name', 'Packing')->first()->id;
                        } else if ($request->inspection == 4) {
                            $piece->paint_date = null;
                            $piece->paint_by = null;
                        }
                    } else {
                        throw new \Exception('Paint operation is already complete or incorrect action performed',663);
                    }
                    break;
                case 'packing':
                    if (!Auth::user()->hasPermission('Packing QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->packing_date) {
                        $piece->packing_qc_status_id = $request->inspection;
                        $piece->packing_qc_date = Carbon::now()->toDateTimeString();
                        $piece->packing_qc_by = Auth::id();
                        $piece->packing_qc_note = $request->qc_status_notes;
                        if ($request->inspection == 4) {
                            $piece->packing_date = null;
                            $piece->packing_by = null;
                        }
                    } else {
                        throw new \Exception('Packing operation is already complete or incorrect action performed',663);
                    }
                    break;
              /*  case 'storing':
                    if (!Auth::user()->hasPermission('Storing Out QC', 'Update')) {
                        abort(403);
                    }
               if (count($pieces)){
                   foreach ($pieces as $piece) {
                       if ($piece->storing_out_date) {
                           $piece->storing_qc_status_id = $request->inspection;
                           $piece->storing_qc_date = Carbon::now()->toDateTimeString();
                           $piece->storing_qc_by = Auth::id();
                           $piece->storing_qc_note = $request->qc_status_notes;
                           if ($request->inspection == 1) {
                               $piece->status_id = Status::where('name', 'Shipping')->first()->id;
                           } else if ($request->inspection == 4) {
                               $piece->storing_out_date = null;
                               $piece->storing_out_by = null;
                           }
                           $piece->save();
                       }
                   }
               }
                    if ($request->inspection == 1) {
                        $packing->update(['out_qc_check' => 1]);
                    } elseif ($request->inspection == 2) {
                        $packing->update(['out_qc_check' => 2]);
                    } elseif ($request->inspection == 3) {
                        $packing->update(['out_qc_check' => 3]);
                    } elseif ($request->inspection == 4) {
                        $packing->update(['out_of_store' => 0, 'out_qc_check' => 4]);
                    }

                    break;*/
                case 'delivery':
                    if (!Auth::user()->hasPermission('Delivery QC', 'Update')) {
                        abort(403);
                    }
                    foreach ($pieces as $piece) {
                        if ($piece->delivery_date) {
                            $piece->delivery_qc_status_id = $request->inspection;
                            $piece->delivery_qc_date = Carbon::now()->toDateTimeString();
                            $piece->delivery_qc_by = Auth::id();
                            $piece->delivery_qc_note = $request->qc_status_notes;
                            if ($request->inspection == 4) {
                                $piece->delivery_date = null;
                                $piece->delivery_by = null;
                            }
                            $piece->save();
                        }
                    }

                    if ($request->inspection == 1) {
                        $packing->update(['is_delivered' => 1, 'delivery_qc_status_id' => 1]);
                    } else {
                        $packing->update(['delivery_qc_status_id' => $request->inspection]);
                    }

                    $open_delivery = $packing->deliveries()->whereNull('saved_at')->first();
                    $data['redirect_url'] = route('deliveries.show',$open_delivery->id);
                    break;
                case 'return':
                    if (!Auth::user()->hasPermission('Return QC', 'Update')) {
                        abort(403);
                    }
                    if ($piece->return_date) {
                        $piece->return_qc_status_id = $request->inspection;
                        $piece->return_qc_date = Carbon::now()->toDateTimeString();
                        $piece->return_qc_by = Auth::id();
                        $piece->return_qc_note = $request->qc_status_notes;
                        if ($request->inspection == 4) {
                            $piece->return_date = null;
                            $piece->return_by = null;
                        }
                    } else {
                        throw new \Exception('Return operation is already complete or incorrect action performed',663);
                    }
                    break;
                default:
                    throw new \Exception('Incorrect action performed',663);
            }

            if ( (!$request->packing_id) &&  $data['success']) {
                $data['success'] = $piece->save();
            }
            if (/*$request->action != 'storing' &&*/  $request->action != 'delivery') {
                QcLog::create([
                    'item_id' => $piece->id,
                    'item_type' => 'Piece',
                    'status' => $request->action,
                    'qc_status_id' => $request->inspection,
                    'qc_by_id' => Auth::id(),
                ]);
            } elseif ($request->action == 'storing' || $request->action == 'delivery'){
                $accesories =  $packing->metalItems->merge($packing->nonMetalItems);
               if (count($packing->pieces))
               {
                   foreach ($packing->pieces as $piece) {
                       QcLog::create([
                           'item_id' => $piece->id,
                           'item_type' => 'Piece',
                           'status' => $request->action,
                           'qc_status_id' => $request->inspection,
                           'qc_by_id' => Auth::id(),
                       ]);
                   }
               }
                if (count($accesories)) {
                    foreach ($accesories as $accessory) {
                        QcLog::create([
                            'item_id' => $accessory->id,
                            'item_type' => 'Accessory',
                            'status' => $request->action,
                            'qc_status_id' => $request->inspection,
                            'qc_by_id' => Auth::id(),
                        ]);
                    }
                }
                if (count($packing->sandwichPanels)) {
                    foreach ($packing->sandwichPanels as $sandwichPanel) {
                        QcLog::create([
                            'item_id' => $sandwichPanel->id,
                            'item_type' => 'Sandwich',
                            'status' => 'Delivery',
                            'qc_status_id' => $request->inspection,
                            'qc_by_id' => Auth::id(),
                        ]);
                    }
                }
            }

            DB::commit();

            // Define group names based on actions
//            $notificationGroup = [];

            //            if ($request->inspection == 1)
//            {
//                switch ($request->action) {
//                    case 'preparation':
//                        if ($piece->mark->is_fitup == 1)
//                        {
//                            $notificationGroup = ['Fabrication Foreman']; // Group names for Preparation QC
//                            break;
//                        }elseif ($piece->mark->is_galvanized == 1)
//                        {
//                            $notificationGroup = ['Shipping Supervisor'];
//                        }elseif ($piece->mark->is_painted == 1){
//                            $notificationGroup = ['Painting Foreman'];
//                        }else
//                        {
//                            $notificationGroup = ['Main Steel Packing'];
//                        }
//                        break;
//                    case 'fitup':
//                        $notificationGroup = ['Welding Foreman'];
//                        break;
//                    case 'welding':
//                        if ($piece->mark->is_galvanized == 1)
//                        {
//                            $notificationGroup = ['Shipping Supervisor'];
//                        }elseif ($piece->mark->is_painted == 1){
//                            $notificationGroup = ['Painting Foreman'];
//                        }else
//                        {
//                            $notificationGroup = ['Main Steel Packing'];
//                        }
//                        break;
//                    case 'galvanization_send':
//                        $notificationGroup = ['Shipping Supervisor'];
//                        break;
//                    case 'galvanization_receive':
//                        if ($piece->mark->is_painted == 1){
//                            $notificationGroup = ['Painting Foreman'];
//                        }else
//                        {
//                            $notificationGroup = ['Main Steel Packing'];
//                        }
//                        break;
//                    case 'paint':
//                        $notificationGroup = ['Main Steel Packing'];
//                        break;
//                    case 'delivery':
//                        $notificationGroup = ['Production Manager']; //
//                        break;
//                    default:
//                        // No specific group for this action
//                        break;
//                }
//                // Add 'QC Manager' to all statuses
//                if (!empty($notificationGroup)) {
//                    $notificationGroup[] = 'Production Manager';
//                }
//
//                // Fetch users from the group(s) and send notifications
//                if (!empty($notificationGroup)) {
//                    $users = User::whereHas('groups', function ($query) use ($notificationGroup) {
//                        $query->whereIn('group_name', $notificationGroup); // Use whereIn for multiple groups
//                    })->get();
//
//                    // Send notification to all users in the group(s)
//                    foreach ($users as $user) {
//                        $user->notify(new UpdatePieceStatusNotification($piece));
//                    }
//                }
//            }


        } catch (\Exception $e) {
            DB::rollBack();
            $data['success']= false;
            ErrorLog::error($e->getMessage());
            ErrorLog::error($e->getFile().' : '.$e->getLine());
            if($e->getCode()==663){
                $data['message']= $e->getMessage();
            }else{
                $data['message']= "Failed to perform action";
            }
        }
        return response()->json($data);
    }

    public function completeAccessoryQCAction(Request $request)
    {
        $request->validate([
            'packing_item_id' =>
                [
                    Rule::requiredIf($request->get('retrieve_item_id') == null),
                    'exists:accessory_packing,accessory_id'
                ],
            'packing_id' =>'required_with:packing_item_id|exists:packings,id',
            'retrieve_item_id' =>
                [
                    Rule::requiredIf($request->get('packing_item_id') == null),
                    'exists:accessory_retrieves,accessory_id'
                ],
            'status_id' => 'nullable|integer|exists:statuses,id',
            'action' => [
                'required',
                'string',
                Rule::in(['paint', 'packing', 'storing', 'return'])
            ],
            'inspection' => 'required|integer|exists:qc_statuses,id',
            'qc_status_notes' => 'nullable|string'
        ]);
        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];

        $packing_item      = DB::table('accessory_packing')->where('packing_id' ,$request->packing_id)
                                 ->where('accessory_id',$request->packing_item_id)->first();
        $retrieve_item      = DB::table('accessory_retrieves')->where('retrieve_id' ,$request->accessory_status_id)
                                  ->where('accessory_id',$request->retrieve_item_id)->first();
        if ($packing_item){
            if (!Auth::user()->hasPermission('Packing QC', 'Update')) {
                abort(403);
            }
            DB::beginTransaction();
            try {
                DB::table('accessory_packing')->where('packing_id' ,$request->packing_id)->where('accessory_id',$request->packing_item_id)
                    ->update([
                   'qc_status_id'           => $request->inspection,
                   'accessory_qc_check_by'  => Auth()->id()
               ]);

                QcLog::create([
                    'item_id' =>$packing_item->accessory_id,
                    'item_type' => 'Accessory'.'-'.$packing_item->item_type,
                    'status' =>'Packing',
                    'qc_status_id' =>$request->inspection,
                    'qc_by_id' =>  Auth::id(),
                ]);
                DB::commit();
                return response()->json($data);
            } catch (\Exception $ex) { DB::rollBack(); }
        }
        elseif ($retrieve_item){
            if (!Auth::user()->hasPermission('Return QC', 'Update')) {
                abort(403);
            }
            DB::beginTransaction();
            try {
             DB::table('accessory_retrieves')->where('retrieve_id' ,$request->accessory_status_id)
                 ->where('accessory_id',$request->retrieve_item_id)
                 ->update([
                    'qc_status_id'          => $request->inspection,
                    'accessory_qc_check_by'     => Auth()->id()
                ]);
                QcLog::create([
                    'item_id' =>$retrieve_item->accessory_id,
                    'item_type' => 'Accessory'.'-'.$retrieve_item->item_type,
                    'status' =>'Retrieve',
                    'qc_status_id' =>$request->inspection,
                    'qc_by_id' =>  Auth::id(),
                ]);
                DB::commit();
                    return response()->json($data);
            } catch (\Exception $ex) {  DB::rollBack();  }
        }


    }

    public function completeSandwichPanelQCAction(Request $request)
    {
        $request->validate([
            'packing_item_id' =>
                [
                    Rule::requiredIf($request->get('retrieve_item_id') == null),
                    'exists:sandwich_panel_packing,item_id'
                ],
            'packing_id' =>'required_with:packing_item_id|exists:packings,id',
            'status_id' => 'nullable|integer|exists:statuses,id',
            'action' => [
                'required',
                'string',
                Rule::in(['paint', 'packing', 'storing', 'return'])
            ],
            'inspection' => 'required|integer|exists:qc_statuses,id',
            'qc_status_notes' => 'nullable|string'
        ]);
        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];
        $packing_item      = DB::table('sandwich_panel_packing')->where('packing_id' ,$request->packing_id)->where('item_id',$request->packing_item_id)->first();
        $sandwich_retrieve = DB::table('sandwich_panel_retrieve')->where('retrieve_id' ,$request->accessory_status_id)->where('item_id',$request->retrieve_item_id)->first();

        if ($packing_item){
            if (!Auth::user()->hasPermission('Packing QC', 'Update')) {
                abort(403);
            }
            DB::beginTransaction();
            try {
                DB::table('sandwich_panel_packing')->where('packing_id' ,$request->packing_id)->where('item_id',$request->packing_item_id)
                    ->update([
                   'qc_status_id'       => $request->inspection,
                   'item_qc_check_by'   => Auth()->id()
               ]);
                QcLog::create([
                    'item_id' =>$packing_item->item_id,
                    'item_type' => 'Sandwich',
                    'status' =>'Packing',
                    'qc_status_id' =>$request->inspection,
                    'qc_by_id' =>  Auth::id(),
                ]);
                DB::commit();
                return response()->json($data);
            } catch (\Exception $ex) {
                DB::rollBack();
            }
        }
        elseif ($sandwich_retrieve)
        {
            if (!Auth::user()->hasPermission('Retrieve QC', 'Update')) {
                abort(403);
            }
            DB::beginTransaction();
            try {
                DB::table('sandwich_panel_retrieve')->where('retrieve_id' ,$request->accessory_status_id)->where('item_id',$request->retrieve_item_id)
                    ->update([
                        'qc_status_id'       => $request->inspection,
                        'item_qc_check_by'   => Auth()->id()
                    ]);
                QcLog::create([
                    'item_id' =>$sandwich_retrieve->item_id,
                    'item_type' => 'Sandwich',
                    'status' =>'Retrieve',
                    'qc_status_id' =>$request->inspection,
                    'qc_by_id' =>  Auth::id(),
                ]);
                DB::commit();
                return response()->json($data);
            } catch (\Exception $ex) {
                DB::rollBack();
            }
        }
    }

    public function trackPiece()
    {
        if (!Auth::user()->hasPermission('Track Pieces', 'Read')) {
            abort(403);
        }
        $pageTitle      = "Track Piece";
        $qc_statuses    = QcStatus::all();
        $jobs           = Job::with('zones.buildings','contract')->latest()->get();
        $statuses       =  Status::whereNotIn('name', ['storing'])->get();
        return view('production::pieces.track',compact('pageTitle','qc_statuses','jobs','statuses'));
    }

    public function getPieceLogs(Request $request)
    {
        if (!Auth::user()->hasPermission('Pieces Log', 'Read')) {
            abort(403);
        }
        $request->validate([
            'id'=>'required|integer|exists:pieces'
        ]);
        $piece = Piece::find($request->id);
        return response()->json($piece->logs()->with('user')->orderBy('action_date','Desc')->get());
    }

    public function piecePreparationUpdate(Request $request)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Read')) {
            abort(403);
        }
        if($request->ajax()){
            $badgeColors = [
                'label-default',
                'label-primary',
                'label-warning',
                'label-danger',
                'label-success',
                'label-info',
                'label-primary'
            ];
            $qbuilder = Piece::where('status_id',1)->with(['mark.building.zone.job.contract','mark.building.zone.job','mark.building.zone',
                'mark.building','mark.profileName', 'mark.profileSize','mark.length','mark.parts.buildingPart.profileSize','mark.parts.buildingPart.grade',
                'mark.parts.buildingPart.length', 'status','user','preparationUser','preparationArea','preparationQcInspector']);

            if($request->mark_id) {
                $qbuilder->whereHas('mark',function($query)use($request){
                    $query->where('id', $request->mark_id);
                });
            }elseif($request->building_id) {
                $qbuilder->whereHas('mark.building',function($query)use($request){
                    $query->where('id', $request->building_id);
                });
            }else if($request->zone_id) {
                $qbuilder->whereHas('mark.building.zone',function($query)use($request){
                    $query->where('id', $request->zone_id);
                });
            }else if($request->job_id) {
                $qbuilder->whereHas('mark.building.zone.job',function($query)use($request){
                    $query->where('id', $request->job_id);
                });
            }

            if($request->status_id){
                if($request->status_id == 11)
                {
                    $qbuilder->where('preparation_qc_status_id', 2)
                        ->orWhere('fit_up_qc_status_id', 2)
                        ->orWhere('welding_qc_status_id', 2)
                        ->orWhere('galvanize_send_qc_status_id', 2)
                        ->orWhere('galvanize_receive_qc_status_id', 2)
                        ->orWhere('paint_qc_status_id', 2)
                        ->orWhere('packing_qc_status_id', 2)
                        ->orWhere('storing_qc_status_id', 2)
                        ->orWhere('delivery_qc_status_id', 2)
                        ->orWhere('return_qc_status_id', 2);
                }else
                {
                    $qbuilder->where('status_id',$request->status_id);

                }
            }

            if($request->has('revision') && !is_null($request->revision)) {
                $qbuilder->where('pieces.revision', $request->revision);

            }
            $qbuilder->select(['pieces.*']);
            return DataTables::of($qbuilder)
                ->addIndexColumn()
                ->setRowAttr([
                    'title' => function($piece) {
                        return $piece->mark->name.' - '.$piece->barcode.' - '.$piece->status->name;
                    },
                ])
                ->make(true);
        }else{
            $pageTitle  = "Pieces";
            $jobs       = Job::with('zones.buildings','contract')->latest()->get();
            $statuses = Status::whereNotIn('name', ['storing'])->get();
            $qc_statuses   = QcStatus::all();
            $dataFiles = [];

            return view('production::pieces.preparation',compact('jobs','pageTitle','dataFiles','statuses','qc_statuses'));
        }
    }
}
