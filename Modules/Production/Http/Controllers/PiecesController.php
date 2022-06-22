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
use Modules\Production\Entities\Zone;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\status;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;

class PiecesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle  = "Pieces";
        $jobs       = Job::with('zones.buildings','contract')->latest()->get();
        $statuses   = Status::all();
        $qc_statuses   = QcStatus::all();
        $dataFiles = [];
        return view('production::pieces.index',compact('jobs','pageTitle','dataFiles','statuses','qc_statuses'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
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
        $request->validate([
            'job_id'           => 'required|integer|exists:jobs,id',
            'zone_id'          => 'required|integer|exists:zones,id',
            'building_id'      => 'required|integer|exists:buildings,id',
            'piece_mark_id'    => 'required|integer|exists:piece_marks,id',
            'quantity'         => 'required|integer|min:1'
        ]);
        $piece_mark_exist = PieceMark::findOrFail($request->piece_mark_id);
        $piece_count = count(Piece::where('mark_id' , $piece_mark_exist->id)->withTrashed()->get());
        $markBarcode = $request->building_id.'-'. $piece_mark_exist->name.'-'.( $piece_count+1);

        DB::beginTransaction();
        try {
            $quantity = intval($request->quantity);
            for ($i = 1; $i <= $quantity; $i++) {
                $piece_count = count(Piece::where('mark_id' , $piece_mark_exist->id)->withTrashed()->get());
                $markBarcode = $request->building_id.'-'. $piece_mark_exist->name.'-'.( $piece_count+1);
                $piece = Piece::create([
                    'mark_id'   => $piece_mark_exist->id,
                    'revision'  => $request->revision_num,
                    'barcode'   => $markBarcode,
                    'created_by' => auth()->id(),
                ]);
            }
            $piece->save();
            DB::commit();
            return redirect('/production/pieces/')->with(['success_msg' => 'Piece Added Successfully']);
            // return redirect(route('pieces.index'))->with('success_msg', 'Data has been imported successfully');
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
    public function update(Request $request, $piece)
    {
        $request->validate([
            'job_id'           => 'required|integer|exists:jobs,id',
            'zone_id'          => 'required|integer|exists:zones,id',
            'building_id'      => 'required|integer|exists:buildings,id',
            'piece_mark_id'    => 'required|integer|exists:piece_marks,id',
        ]);
        $piece_mark_exist = PieceMark::findOrFail($request->piece_mark_id);
        DB::beginTransaction();
        try {
            $piece              = Piece::findOrFail($piece);
            $piece -> mark_id    = $piece_mark_exist->id;
            $piece -> revision   = $request->revision_num;
            $piece -> updated_by = auth()->id();

            $piece->save();
            DB::commit();
            return redirect('/production/pieces')->with(['success_msg' => 'Piece Edited Successfully']);
            // return redirect(route('pieces.index'))->with('success_msg', 'Data has been imported successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error_msg' => 'Failed to import data']);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $piece     = Piece::findOrFail($id);

        if ( $piece->delete() )
        {
            return back()->with('success_msg','Piece has been deleted successfully');
        }else
        {
            return back()->withErrors(['error'=>'Failed to delete Piece']);
        }
    }

    public function getPieces(Request $request){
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
        /*return Building::find($request->building_id)->pieceMarks()->with(['pieces'=>function($query) use ($request){
            if($request->status_id){
                $query->where('status_id' ,$request->status_id);
            }
        },'pieces.status','profileName','profileSize'])->get();*/
        $eqBuilder = $request->has('building_id')?Piece::whereHas('mark.building',function($query) use ($request){
            $query->where('id' ,$request->building_id);
        }):Piece::where('barcode',$request->piece_barcode);
        $eqBuilder->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','user','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
        if($request->has('status_id')&& !empty($request->status_id)){
            $eqBuilder->where('status_id' ,$request->status_id);
        }
        $data['pieces'] = $eqBuilder->get();
        $data['status'] = $request->has('status_id')&& !empty($request->status_id)?Status::find($request->status_id)->name:'All';
        /*$data = [
            'success'   => true,
            'message'   => "Data Has been retrieved successfully",
            'building'  => $building,
            'pieces'    => $pieces,
            'status'    => $status
        ];*/
        return response()->json($data);
    }

    public function completeAction(Request $request)
    {
        $request->validate([
            'id'        => 'required|integer|exists:pieces',
            'status_id' => 'sometimes|nullable|integer|exists:statuses,id',
            'action'    => [
                'required',
                'string',
                Rule::in(['fitup', 'welding', 'galvanization_send', 'galvanization_receive', 'shipping', 'paint', 'delivery', 'return'])
            ]
        ]);

        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];

        $piece = Piece::find($request->id);

        if((!Auth::user()->foreman) || (!Auth::user()->foreman->area)){
            $data=[
                'success'   => false,
                'message'   => 'User is not a foreman'
            ];
        }else{
            switch ($request->action){
                case 'fitup':
                    if(empty($piece->fit_up_date)){
                        $piece->fit_up_date     = Carbon::now()->toDateTimeString();
                        $piece->fit_up_by       = Auth::id();
                        $piece->fit_up_area_id  = Auth::user()->foreman->area->id;
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'welding':
                    if(empty($piece->welding_date) && $piece->fit_up_qc_status_id ==1){
                        $piece->welding_date    = Carbon::now()->toDateTimeString();
                        $piece->welding_by      = Auth::id();
                        $piece->welding_area_id = Auth::user()->foreman->area->id;
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Welding operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'galvanization_send':
                    if(empty($piece->galvanize_send_date) && $piece->is_galvanized && $piece->welding_qc_status_id==1){
                        $piece->galvanize_send_date = Carbon::now()->toDateTimeString();
                        $piece->galvanize_send_by   = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Galvanization operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'galvanization_receive':
                    if(empty($piece->galvanize_receive_date) && $piece->is_galvanized && $piece->galvanize_send_qc_status_id==1){
                        $piece->galvanize_receive_date = Carbon::now()->toDateTimeString();
                        $piece->galvanize_receive_by   = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Galvanization operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'paint':
                    if(empty($piece->paint_date) && $piece->is_painted && (($piece->is_galvanized && $piece->galvanize_receive_qc_status_id==1) || ($piece->welding_qc_status_id==1 && !$piece->is_galvanized))){
                        $piece->paint_date  = Carbon::now()->toDateTimeString();
                        $piece->paint_by    = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Paint operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'shipping':
                    if(
                        empty($piece->shipping_date) &&
                        (
                            ($piece->is_painted && $piece->paint_qc_status_id == 1) ||
                            ($piece->is_galvanized && $piece->galvanize_receive_qc_status_id == 1 && !$piece->is_painted) ||
                            ($piece->welding_qc_date && (!$piece->is_galvanized) && (!$piece->is_painted))
                        )
                    ){
                        $piece->shipping_date  = Carbon::now()->toDateTimeString();
                        $piece->shipping_by    = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Paint operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'delivery':
                    if(empty($piece->delivery_date) && $piece->shipping_date){
                        $piece->delivery_date   = Carbon::now()->toDateTimeString();
                        $piece->delivery_by     = Auth::id();
                        $piece->status_id       = Status::where('name','Delivery')->first()->id;
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Delivery operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'return':
                    if(empty($piece->return_by) && $piece->delivery_qc_status_id==1){
                        $piece->return_date  = Carbon::now()->toDateTimeString();
                        $piece->return_by    = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Return operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                default:
                    $data=[
                        'success'   => false,
                        'message'   => 'Incorrect action performed'
                    ];
                    break;
            }
            if($data['success']){
                $data['success'] = $piece->save();

                $data['building'] = $piece->mark->building()->with('zone.job.contract.customer')->first();

                /*$eqBuilder = Piece::whereHas('mark.building',function($query) use ($data){
                    $query->where('id' ,$data['building']->id);
                })->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','user','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
                if($request->status_id){
                    $eqBuilder->where('status_id' ,$request->status_id);
                }
                $data['pieces'] = $eqBuilder->get();*/


                $eqBuilder = $request->has('status_id')?Piece::whereHas('mark.building',function($query) use ($request,$data){
                    $query->where('id' ,$data['building']->id);
                }):Piece::where('id',$request->id);
                $eqBuilder->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','user','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
                if($request->has('status_id')&& !empty($request->status_id)){
                    $eqBuilder->where('status_id' ,$request->status_id);
                }
                $data['pieces'] = $eqBuilder->get();


                $data['status'] = $request->status_id?Status::find($request->status_id)->name:'All';
            }
        }
        return response()->json($data);
    }

    public function completeQCAction(Request $request)
    {
        $request->validate([
            'id'                => 'required|integer|exists:pieces',
            'status_id'         => 'nullable|integer|exists:statuses,id',
            'action'            => [
                'required',
                'string',
                Rule::in(['fitup', 'welding', 'galvanization_send', 'galvanization_receive', 'paint', 'delivery', 'return'])
            ],
            'inspection'        => 'required|integer|exists:qc_statuses,id',
            'qc_status_notes'   => 'nullable|string'
        ]);
        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];
        $piece = Piece::find($request->id);
        switch ($request->action){
            case 'fitup':
                if($piece->fit_up_date){
                    $piece->fit_up_qc_status_id = $request->inspection;
                    $piece->fit_up_qc_note      = $request->qc_status_notes;
                    $piece->fit_up_qc_date      = Carbon::now()->toDateTimeString();
                    $piece->fit_up_qc_by        = Auth::id();
                    if($request->inspection==1){
                        $piece->status_id = Status::where('name','Welding')->first()->id;
                    }else if($request->inspection==4){
                        $piece->fit_up_date = null;
                        $piece->fit_up_by   = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Fit-Up operation is not complete or incorrect action performed'
                    ];
                }
                break;
            case 'welding':
                if($piece->welding_date){
                    $piece->welding_qc_status_id = $request->inspection;
                    $piece->welding_qc_note      = $request->qc_status_notes;
                    $piece->welding_qc_date      = Carbon::now()->toDateTimeString();
                    $piece->welding_qc_by        = Auth::id();
                    if($request->inspection==1){
                        if($piece->is_galvanized){
                            $piece->status_id = Status::where('name','Galvanization')->first()->id;
                        }else if($piece->is_painted){
                            $piece->status_id = Status::where('name','Painting')->first()->id;
                        }else{
                            $piece->status_id = Status::where('name','Shipping')->first()->id;
                        }
                    }else if($request->inspection==4){
                        $piece->welding_date    = null;
                        $piece->welding_by      = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Fit-Up operation is not complete or incorrect action performed'
                    ];
                }
                break;
            case 'galvanization_send':
                if($piece->is_galvanized && $piece->galvanize_send_date){
                    $piece->galvanize_send_qc_status_id = $request->inspection;
                    $piece->galvanize_send_qc_date      = Carbon::now()->toDateTimeString();
                    $piece->galvanize_send_qc_by        = Auth::id();
                    $piece->galvanize_send_qc_note      = $request->qc_status_notes;
                    if($request->inspection==4){
                        $piece->galvanize_send_date = null;
                        $piece->galvanize_send_by   = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Galvanization operation is already complete or incorrect action performed'
                    ];
                }
                break;
            case 'galvanization_receive':
                if($piece->is_galvanized && $piece->galvanize_receive_date){
                    $piece->galvanize_receive_qc_status_id  = $request->inspection;
                    $piece->galvanize_receive_qc_date       = Carbon::now()->toDateTimeString();
                    $piece->galvanize_receive_qc_by         = Auth::id();
                    $piece->galvanize_receive_qc_note       = $request->qc_status_notes;
                    if($request->inspection==1){
                        if($piece->is_painted){
                            $piece->status_id = Status::where('name','Painting')->first()->id;
                        }else{
                            $piece->status_id = Status::where('name','Shipping')->first()->id;
                        }
                    }else if($request->inspection==4){
                        $piece->galvanize_receive_date = null;
                        $piece->galvanize_receive_by   = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Galvanization operation is already complete or incorrect action performed'
                    ];
                }
                break;
            case 'paint':
                if($piece->is_painted && $piece->paint_date){
                    $piece->paint_qc_status_id  = $request->inspection;
                    $piece->paint_qc_date       = Carbon::now()->toDateTimeString();
                    $piece->paint_qc_by         = Auth::id();
                    $piece->paint_qc_note       = $request->qc_status_notes;
                    if ($request->inspection==1){
                        $piece->status_id = Status::where('name','Shipping')->first()->id;
                    }else if($request->inspection==4){
                        $piece->paint_date = null;
                        $piece->paint_by   = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Paint operation is already complete or incorrect action performed'
                    ];
                }
                break;
            case 'delivery':
                if($piece->delivery_date){
                    $piece->delivery_qc_status_id  = $request->inspection;
                    $piece->delivery_qc_date       = Carbon::now()->toDateTimeString();
                    $piece->delivery_qc_by         = Auth::id();
                    $piece->delivery_qc_note       = $request->qc_status_notes;
                    if ($request->inspection==1){
                        $piece->return_date         = null;
                        $piece->return_by           = null;
                        $piece->return_qc_status_id = null;
                        $piece->return_qc_date      = null;
                        $piece->return_qc_by        = null;
                        $piece->return_qc_note      = null;
                        $piece->status_id = Status::where('name','Delivered')->first()->id;
                    }else if($request->inspection==4){
                        $piece->delivery_date = null;
                        $piece->delivery_by   = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Paint operation is already complete or incorrect action performed'
                    ];
                }
                break;
            case 'return':
                if($piece->return_date){
                    $piece->return_qc_status_id  = $request->inspection;
                    $piece->return_qc_date       = Carbon::now()->toDateTimeString();
                    $piece->return_qc_by         = Auth::id();
                    $piece->return_qc_note       = $request->qc_status_notes;
                    if ($request->inspection==1){
                        $piece->status_id                       = Status::where('name','Fit-Up')->first()->id;
                        $piece->fit_up_date                     = null;
                        $piece->fit_up_by                       = null;
                        $piece->fit_up_qc_status_id             = null;
                        $piece->welding_date                    = null;
                        $piece->welding_by                      = null;
                        $piece->welding_qc_status_id            = null;
                        $piece->galvanize_send_date             = null;
                        $piece->galvanize_send_by               = null;
                        $piece->galvanize_send_qc_status_id     = null;
                        $piece->galvanize_receive_date          = null;
                        $piece->galvanize_receive_by            = null;
                        $piece->galvanize_receive_qc_status_id  = null;
                        $piece->paint_date                      = null;
                        $piece->paint_by                        = null;
                        $piece->paint_qc_status_id              = null;
                        $piece->shipping_date                   = null;
                        $piece->shipping_by                     = null;
                        $piece->delivery_date                   = null;
                        $piece->delivery_by                     = null;
                        $piece->delivery_qc_status_id           = null;
                        $piece->return_by                       = null;
                        $piece->return_qc_status_id             = null;
                    }else if($request->inspection==4){
                        $piece->return_date = null;
                        $piece->return_by   = null;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Paint operation is already complete or incorrect action performed'
                    ];
                }
                break;
            default:
                $data=[
                    'success'   => false,
                    'message'   => 'Incorrect action performed'
                ];
                break;
        }
        // dd($request->inspection,$piece->fit_up_qc_inspect_status ,$piece->fit_up_complete_date);
        if($data['success']){
            $data['success'] = $piece->save();
            $data['building'] = $piece->mark->building()->with('zone.job.contract.customer')->first();
            /*$eqBuilder = Piece::whereHas('mark.building',function($query) use ($data){
                $query->where('id' ,$data['building']->id);
            })->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','user','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
            if($request->status_id){
                $eqBuilder->where('status_id' ,$request->status_id);
            }
            $data['pieces'] = $eqBuilder->get();*/

            $eqBuilder = $request->has('status_id')?Piece::whereHas('mark.building',function($query) use ($request,$data){
                $query->where('id' ,$data['building']->id);
            }):Piece::where('id',$request->id);
            $eqBuilder->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','user','fitUpUser','fitUpArea','fitUpQcInspector','weldingUser','weldingArea','weldingQcInspector','galvanizeSendUser','galvanizeSendQcInspector','galvanizeReceiveUser','galvanizeReceiveQcInspector','paintUser','paintQcInspector','shippingUser','deliveryUser','deliveryQcInspector','returnUser','returnQcInspector']);
            if($request->has('status_id')&& !empty($request->status_id)){
                $eqBuilder->where('status_id' ,$request->status_id);
            }
            $data['pieces'] = $eqBuilder->get();

            $data['status'] = $request->status_id?Status::find($request->status_id)->name:'All';
        }
        return response()->json($data);
    }

    public function trackPiece()
    {
        $pageTitle      = "Track Piece";
        $qc_statuses    = QcStatus::all();
        return view('production::pieces.track',compact('pageTitle','qc_statuses'));
    }
}
