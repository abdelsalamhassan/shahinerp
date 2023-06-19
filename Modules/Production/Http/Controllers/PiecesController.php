<?php

namespace Modules\Production\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Log;
use Modules\Production\Entities\Packing;
use Modules\Production\Entities\PiecePart;
use Modules\Production\Entities\PreparedPart;
use Modules\Production\Entities\Zone;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\status;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Illuminate\Support\Facades\Log as ErrorLog;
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
            $qbuilder = Piece::with(['mark.building.zone.job'=>function($query)use($request){
                if($request->job_id && !$request->zone_id && !$request->building_id) {
                    $query->where('id', $request->job_id);
                }
            },'mark.building.zone'=>function($query)use($request){
                if($request->zone_id && !$request->building_id) {
                    $query->where('id', $request->zone_id);
                }
            },'mark.building'=>function($query)use($request){
                if($request->building_id) {
                    $query->where('id', $request->building_id);
                }
            },'mark.profileName','mark.profileSize','mark.length', 'status','user','preparationUser','preparationArea','preparationQcInspector','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','packingUser','packingQcInspector','storingInUser','storingOutUser','storingQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
            if($request->status_id){
                $qbuilder->where('status_id',$request->status_id);
            }
            $qbuilder->select('*');
            return DataTables::of($qbuilder)
                /*->addColumn('status' , function ($building){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_building_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('building.destroy',['id' =>  $building->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteBuilding">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })*/
                /*->rawColumns(['status'])*/
                ->addIndexColumn()
                ->make(true);
        }else{
            $pageTitle  = "Pieces";
            $jobs       = Job::with('zones.buildings','contract')->latest()->get();
            $statuses   = Status::all();
            $qc_statuses   = QcStatus::all();
            $dataFiles = [];

            return view('production::pieces.index',compact('jobs','pageTitle','dataFiles','statuses','qc_statuses'));
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('Pieces', 'Create')) {
            abort(403);
        }
        $pageTitle    = "Add Single Piece" ;
        $jobs         = Job::with('contract')->get();
        $profileNames = ProfileName::all();
        $profileSizes = ProfileSize::all();
        $pieceMarks   = PieceMark::all();
        $buildings    = Building::all();
        $zones        = Zone::all();
        return view('production::pieces.singlePiece',compact('pageTitle','jobs','profileNames','profileSizes','pieceMarks','buildings','zones'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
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
        $piece_mark_exist = PieceMark::findOrFail($request->piece_mark_id);

        DB::beginTransaction();
        try {
            $quantity = intval($request->quantity);
            for ($i = 1; $i <= $quantity; $i++) {
                $nextID = Piece::max('id')+1;
                $piece = Piece::create([
                    'mark_id'   => $piece_mark_exist->id,
                    'revision'  => $request->revision_num,
                    'barcode'   => 'PM'.str_pad($nextID,10,'0',STR_PAD_LEFT),
                    'created_by' => auth()->id(),
                ]);
            }
            $piece->save();
            DB::commit();
            return redirect('/production/pieces/')->with(['success_msg' => 'Piece Added Successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'Failed to import data']);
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
    public function edit($piece)
    {
        if (!Auth::user()->hasPermission('Pieces', 'Update')) {
            abort(403);
        }
        $pageTitle = "Edit Piece";
        $piece         = Piece::findOrFail($piece);
        $jobs         = Job::with('contract')->get();
        $profileNames = ProfileName::all();
        $profileSizes = ProfileSize::all();
        $pieceMarks   = PieceMark::all();
        $buildings    = Building::all();
        $zones        = Zone::all();
        return view('production::pieces.edit',compact('pageTitle','piece','jobs','profileNames','profileSizes','pieceMarks','buildings','zones'));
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
        $piece_mark_exist = PieceMark::findOrFail($request->piece_mark_id);

        $piece->mark_id = $piece_mark_exist->id;
        $piece->revision = $request->revision_num;
        $origPiece = $piece->fresh();
        $diffs = array_diff_assoc($piece->getAttributes(), $origPiece->getAttributes());
        $piece->updated_by = auth()->id();
        $updated = empty($diffs) ?: $piece->save();
        if ($updated) {
            return redirect('/production/pieces')->with(['success_msg' => 'Piece Edited Successfully']);
        } else {
            return back()->withErrors(['error_msg' => 'Failed To Edit Piece']);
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
            return back()->with('success_msg', 'Piece has been deleted successfully');
        } else {
            return back()->withErrors(['error' => 'Failed to delete Piece']);
        }
    }

    public function getPieces(Request $request){
        if (!Auth::user()->hasPermission('Pieces', 'Read')) {
            abort(403);
        }
        $request->validate([
            'building_id'   => 'required_without:piece_barcode|integer|exists:buildings,id',
            'piece_barcode' => 'required_without:building_id|exists:pieces,barcode',
            'status_id'     => 'nullable|sometimes|integer|exists:statuses,id'
        ]);
        $data = [
            'success'   => true,
            'message'   => "Data Has been retrieved successfully",
        ];
        $data['building'] = $request->has('building_id')?Building::with('zone.job.contract.customer')->find($request->building_id):null;
        $eqBuilder = $request->has('building_id')?
            Piece::whereHas('mark.building',function($query) use ($request){
            $query->where('id' ,$request->building_id);
        })
            :
            Piece::where('barcode',$request->piece_barcode);
        $eqBuilder->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize','mark.length', 'status','user','preparationUser','preparationArea','preparationQcInspector','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','packingUser','packingQcInspector','storingInUser','storingOutUser','storingQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
        if($request->has('status_id')&& !empty($request->status_id)){
            $eqBuilder->where('status_id' ,$request->status_id);
        }
        $data['pieces'] = $eqBuilder->get();
        $data['status'] = $request->has('status_id')&& !empty($request->status_id)?Status::find($request->status_id)->name:'All';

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
            ]
        ]);

        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];

        $piece = Piece::with('mark.parts.buildingPart','mark.building.zone.job')->find($request->id);
        if((!Auth::user()->foreman) || (!Auth::user()->foreman->area)){
            $data=[
                'success'   => false,
                'message'   => 'User is not a foreman'
            ];
        }else{
            DB::beginTransaction();
            try {
                switch ($request->action) {
                    case 'preparation':
                        if (!Auth::user()->hasPermission('Preparation', 'Update')) {
                            abort(403);
                        }
                        if (empty($piece->preparation_date)) {
                            if (count($piece->mark->parts)) {
                                foreach ($piece->mark->parts as $part) {
                                    $prepared = PreparedPart::where([
                                        'job_id' => $piece->mark->building->zone->job->id,
                                        'profile_size_id' => $part->buildingPart->profile_size_id,
                                        'length_id' => $part->buildingPart->length_id,
                                        'grade_id' => $part->buildingPart->grade_id,
                                        ['remaining', '>', 0],
                                    ])->oldest()->get();
                                    $remain = $prepared->sum('remaining');
                                    if ($remain < $part->quantity) {
                                        throw new \Exception("Available prepared quantity is not enough", 663);
                                    } else {
                                        $qty = $part->quantity;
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
                                $piece->preparation_area_id = Auth::user()->foreman->area->id;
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
                            $piece->fit_up_area_id = Auth::user()->foreman->area->id;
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
                            $piece->welding_area_id = Auth::user()->foreman->area->id;
                        } else {
                            throw new \Exception('Welding operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'galvanization_send':
                        if (!Auth::user()->hasPermission('Send To Galvanization', 'Update')) {
                            abort(403);
                        }
                        if (empty($piece->galvanize_send_date) && $piece->mark->is_galvanized && $piece->welding_qc_status_id == 1) {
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
                        if (empty($piece->paint_date) && $piece->mark->is_painted && (($piece->mark->is_galvanized && $piece->galvanize_receive_qc_status_id == 1) || ($piece->welding_qc_status_id == 1 && !$piece->mark->is_galvanized))) {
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
                                ($piece->welding_qc_date && (!$piece->mark->is_galvanized) && (!$piece->mark->is_painted))
                            )
                        ) {

                            $piece->packing_date = Carbon::now()->toDateTimeString();
                            $piece->packing_by = Auth::id();
                        } else {
                            throw new \Exception('Packing operation is already complete or incorrect action performed',663);
                        }
                        break;
                    case 'storing':
                        //                    if (!Auth::user()->hasPermission('Storing', 'Update')) {
                        //                        abort(403);
                        //                    }
                        //                    if(empty($piece->storing_date) && (
                        //                        (($piece->mark->is_galvanized && $piece->galvanize_receive_qc_status_id==1) || ($piece->mark->is_painted && $piece->paint_qc_status_id == 1)  )
                        //                        || ($piece->welding_qc_status_id==1 && $piece->packing_qc_status_id==1 && !$piece->mark->is_galvanized && $piece->mark->is_painted)
                        //                        )
                        //                        ){
                        //                        $piece->packing_date  = Carbon::now()->toDateTimeString();
                        //                        $piece->packing_by    = Auth::id();
                        //                    }else{
                        //                        $data=[
                        //                            'success'   => false,
                        //                            'message'   => 'Storing operation is already complete or incorrect action performed'
                        //                        ];
                        //                    }
                        break;
                    case 'shipping':
                        //                    dd($request->all());
                        if (!Auth::user()->hasPermission('Shipping', 'Update')) {
                            abort(403);
                        }
                        $pieces = Piece::whereHas('packing', function ($q) use ($request) {
                            $q->where('packing_id', $request->packing_id)->whereNotNull('saved_at')->where('out_qc_check', 1);
                        })->get();
                        $packing = Packing::where('id', $request->packing_id)->first();
                        foreach ($pieces as $piece) {
                            if (empty($piece->shipping_date) &&
                                (
                                    ($piece->mark->is_painted && $piece->paint_qc_status_id == 1) ||
                                    ($piece->mark->is_galvanized && $piece->galvanize_receive_qc_status_id == 1 && !$piece->mark->is_painted) ||
                                    ($piece->welding_qc_date && $piece->storing_qc_date && $piece->packing_qc_date && (!$piece->mark->is_galvanized) && (!$piece->mark->is_painted))
                                )
                            ) {
                                if ($piece->storing_out_date) {
                                    $piece->shipping_date = Carbon::now()->toDateTimeString();
                                    $piece->shipping_by = Auth::id();
                                    $piece->status_id = Status::where('name', 'Delivery')->first()->id;
                                    $piece->save();
                                }
                            }
                        }
                        $packing->update([
                            'is_shipping' => 1,
                        ]);
                        break;
                    /* case 'delivery':
                        if (!Auth::user()->hasPermission('Delivery', 'Update')) {
                            abort(403);
                        }
                        if(empty($piece->delivery_date) && $piece->shipping_date){
                            $piece->delivery_date   = Carbon::now()->toDateTimeString();
                            $piece->delivery_by     = Auth::id();
                        }else{
                            $data=[
                                'success'   => false,
                                'message'   => 'Delivery operation is already complete or incorrect action performed'
                            ];
                        }
                        break;
                    case 'return':
                        if (!Auth::user()->hasPermission('Return', 'Update')) {
                            abort(403);
                        }
                        if(empty($piece->return_by) && $piece->delivery_qc_status_id==1){
                            $piece->return_date  = Carbon::now()->toDateTimeString();
                            $piece->return_by    = Auth::id();
                        }else{
                            $data=[
                                'success'   => false,
                                'message'   => 'Return operation is already complete or incorrect action performed'
                            ];
                        }
                        break; */
                    default:
                        throw new \Exception('Incorrect action performed',663);
//                    break;
                }
                    $piece->save();
                   /* $data['building'] = $piece->mark->building()->with('zone.job.contract.customer')->first();
                    $eqBuilder = $request->has('status_id') ? Piece::whereHas('mark.building', function ($query) use ($request, $data) {
                        $query->where('id', $data['building']->id);
                    }) : Piece::where('id', $request->id);
                    $eqBuilder->with(['mark.building.zone.job.contract.customer', 'mark.profileName', 'mark.profileSize', 'mark.length', 'status', 'user', 'preparationUser', 'preparationArea', 'preparationQcInspector', 'fitUpUser', 'fitUpArea', 'fitUpQcInspector', 'weldingUser', 'weldingArea', 'weldingQcInspector', 'galvanizeSendUser', 'galvanizeSendQcInspector', 'galvanizeReceiveUser', 'galvanizeReceiveQcInspector', 'paintUser', 'paintQcInspector', 'packingUser', 'packingQcInspector', 'storingInUser', 'storingOutUser', 'storingQcInspector', 'shippingUser', 'deliveryUser', 'deliveryQcInspector', 'returnUser', 'returnQcInspector']);
                    if ($request->has('status_id') && !empty($request->status_id)) {
                        $eqBuilder->where('status_id', $request->status_id);
                    }
                    $data['pieces'] = $eqBuilder->get();
                    $data['status'] = $request->status_id ? Status::find($request->status_id)->name : 'All';*/
                    DB::commit();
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
        $piece = Piece::with('mark','parts.preparedPart')->find($request->id);
        $packing = Packing::where('id' , $request->packing_id)->first();
        $pieces = Piece::whereHas('packing', function ($q) use ($request) {
            $q->where('packing_id',$request->packing_id);
        })->get();
//        dd($request->all() , $request->packing_id);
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
                                $piece->status_id = Status::where('name', 'Welding')->first()->id;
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
//                                $piece->status_id = Status::where('name', 'Shipping')->first()->id;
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
                        /*                    if ($request->inspection==1){
                                                $piece->status_id = Status::where('name','Storing')->first()->id;
                                            }else*/
                        if ($request->inspection == 4) {
                            $piece->packing_date = null;
                            $piece->packing_by = null;
                        }
                    } else {
                        throw new \Exception('Packing operation is already complete or incorrect action performed',663);
                    }
                    break;
                case 'storing':
                    if (!Auth::user()->hasPermission('Storing QC', 'Update')) {
                        abort(403);
                    }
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
                    if ($request->inspection == 1) {
                        $packing->update(['out_qc_check' => 1]);
                    } elseif ($request->inspection == 2) {
                        $packing->update(['out_qc_check' => 2]);
                    } elseif ($request->inspection == 3) {
                        $packing->update(['out_qc_check' => 3]);
                    } elseif ($request->inspection == 4) {
                        $packing->update(['out_of_store' => 0, 'out_qc_check' => 4]);
                    }
//                    throw new \Exception('Storing operation is already complete or incorrect action performed',663);

                    break;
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
                            /*   if ($request->inspection == 1) {
                                   $piece->status_id = Status::where('name', 'Delivered')->first()->id;
                               } else */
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
                    /*throw new \Exception('Delivery operation is already complete or incorrect action performed',663);*/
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
                    break;
            }// dd($request->inspection,$piece->fit_up_qc_inspect_status ,$piece->fit_up_complete_date);
            if ($data['success']) {
                $data['success'] = $piece->save();
               /* $data['building'] = $piece->mark->building()->with('zone.job.contract.customer')->first();

                $eqBuilder = $request->has('status_id') ? Piece::whereHas('mark.building', function ($query) use ($request, $data) {
                    $query->where('id', $data['building']->id);
                }) : Piece::where('id', $request->id);
                $eqBuilder->with(['mark.building.zone.job.contract.customer', 'mark.profileName', 'mark.profileSize', 'mark.length', 'status', 'user', 'preparationUser', 'preparationArea', 'preparationQcInspector', 'fitUpUser', 'fitUpArea', 'fitUpQcInspector', 'weldingUser', 'weldingArea', 'weldingQcInspector', 'galvanizeSendUser', 'galvanizeSendQcInspector', 'galvanizeReceiveUser', 'galvanizeReceiveQcInspector', 'paintUser', 'paintQcInspector', 'packingUser', 'packingQcInspector', 'storingInUser', 'storingOutUser', 'storingQcInspector', 'shippingUser', 'deliveryUser', 'deliveryQcInspector', 'returnUser', 'returnQcInspector']);
                if ($request->has('status_id') && !empty($request->status_id)) {
                    $eqBuilder->where('status_id', $request->status_id);
                }
                $data['pieces'] = $eqBuilder->get();

                $data['status'] = $request->status_id ? Status::find($request->status_id)->name : 'All';*/
            }
            DB::commit();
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

//        dd($packing_item , $retrieve_item , $request->retrieve_item_id , $request->all());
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
                DB::commit();
                    return response()->json($data);
            } catch (\Exception $ex) {  DB::rollBack();  }
        }


    }

    public function completeSandwichPanelQCAction(Request $request)
    {
//        dd($request->all(),$request->packing_id);
        $request->validate([
            'packing_item_id' =>
                [
                    Rule::requiredIf($request->get('retrieve_item_id') == null),
                    'exists:sandwich_panel_packing,item_id'
                ],
            'packing_id' =>'required_with:packing_item_id|exists:packings,id'/*,
            'retrieve_item_id' =>
                [
                    Rule::requiredIf($request->get('packing_item_id') == null),
                    'exists:accessory_retrieves,accessory_id'
                ]*/,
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
                DB::commit();
                return response()->json($data);
            } catch (\Exception $ex) {
                DB::rollBack();
            }
        }
        /*elseif ($retrieve_item){
            if (!Auth::user()->hasPermission('Return QC', 'Update')) {
                abort(403);
            }
            DB::beginTransaction();
            try {
             DB::table('accessory_retrieves')->where('retrieve_id' ,$request->accessory_status_id)->where('accessory_id',$request->retrieve_item_id)
                 ->update([
                    'qc_status_id'          => $request->inspection,
                    'accessory_qc_check_by'     => Auth()->id()
                ]);
                DB::commit();
                    return response()->json($data);
            } catch (\Exception $ex) {  DB::rollBack();  }
        }*/
    }

    public function trackPiece()
    {
        if (!Auth::user()->hasPermission('Track Pieces', 'Read')) {
            abort(403);
        }
        $pageTitle      = "Track Piece";
        $qc_statuses    = QcStatus::all();
        return view('production::pieces.track',compact('pageTitle','qc_statuses'));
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
}
