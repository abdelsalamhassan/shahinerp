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

//        dd($jobs);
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
            'quantity'         => 'required|integer|min:1',
            'profile_name_id'  => 'required|integer|exists:profile_names,id',
            'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
            'length'           => 'required|integer|min:1',
            'area'             => 'required|numeric|min:1',
            'weight'           => 'required|numeric|min:1',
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
            return back() ->with(['success_msg' => 'Piece Added Successfully']);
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
        //
    }

    public function getPieces(Request $request){
        $request->validate([
            'building_id'   => 'required|integer|exists:buildings,id',
            'status_id'     => 'nullable|integer|exists:statuses,id'
        ]);
        $building = Building::with('zone.job.contract.customer')->find($request->building_id);
        /*return Building::find($request->building_id)->pieceMarks()->with(['pieces'=>function($query) use ($request){
            if($request->status_id){
                $query->where('status_id' ,$request->status_id);
            }
        },'pieces.status','profileName','profileSize'])->get();*/
        $eqBuilder = Piece::whereHas('mark.building',function($query) use ($request){
            $query->where('id' ,$request->building_id);
        })->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','user','fitUpUser','fitUpArea','fitUpQcStatus','fitUpQcInspector']);
        if($request->status_id){
            $eqBuilder->where('status_id' ,$request->status_id);
        }
        $pieces = $eqBuilder->get();
        $status = $request->status_id?Status::find($request->status_id)->name:'All';
        $data = [
            'success'   => true,
            'message'   => "Data Has been retrieved successfully",
            'building'  => $building,
            'pieces'    => $pieces,
            'status'    => $status
        ];
        return response()->json($data);
    }

    public function completeAction(Request $request)
    {
        $request->validate([
            'id'        => 'required|integer|exists:pieces',
            'status_id' => 'nullable|integer|exists:statuses,id',
            'action'    => [
                'required',
                'string',
                Rule::in(['fitup', 'welding', 'galvanization', 'paint', 'delivery'])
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
                    if(empty($piece->fit_up_complete_date)){
                        $piece->fit_up_complete_date = Carbon::now()->toDateTimeString();
                        $piece->fit_up_complete_by = Auth::id();
                        $piece->fit_up_area_id = Auth::user()->foreman->area->id;
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'welding':
                    if(empty($piece->welding_complete_date) && $piece->fit_up_qc_inspect_status){
                        $piece->welding_complete_date = Carbon::now()->toDateTimeString();
                        $piece->welding_complete_by = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Welding operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'galvanization':
                    if(empty($piece->galvanization_complete_date) && $piece->is_galvanization_required && $piece->welding_qc_inspect_status){
                        $piece->galvanization_complete_date = Carbon::now()->toDateTimeString();
                        $piece->galvanization_complete_by = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Galvanization operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'paint':
                    if(empty($piece->painting_complete_date) && (($piece->is_galvanization_required && $piece->galvanization_qc_inspect_status) || ($piece->is_galvanization_required==0 && $piece->welding_qc_inspect_status && !is_null($piece->is_galvanization_required)))){
                        $piece->painting_complete_date = Carbon::now()->toDateTimeString();
                        $piece->painting_complete_by = Auth::id();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Paint operation is already complete or incorrect action performed'
                        ];
                    }
                    break;
                case 'delivery':
                    if(empty($piece->delivery_complete_date) && $piece->painting_qc_inspect_status){
                        $piece->delivery_complete_date  = Carbon::now()->toDateTimeString();
                        $piece->delivery_complete_by    = Auth::id();
                        $piece->status_id               = Status::where('name','Complete')->first()->id;
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Delivery operation is already complete or incorrect action performed'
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
                $eqBuilder = Piece::whereHas('mark.building',function($query) use ($data){
                    $query->where('id' ,$data['building']->id);
                })->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','fitUpUser','fitUpArea','fitUpQcStatus','fitUpQcInspector']);
                if($request->status_id){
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
            'id'            =>'required|integer|exists:pieces',
            'status_id'     => 'nullable|integer|exists:statuses,id',
            'action'        => [
                'required',
                'string',
                Rule::in(['fitup', 'welding', 'galvanization', 'paint'])
            ],
            'inspection'    => 'required|integer',
            'galvanization' => 'sometimes|boolean|required_if:action,weldingQC'
        ]);
        $data=[
            'success'   => true,
            'message'   => 'Action completed successfully'
        ];
        $piece = Piece::find($request->id);
        // dd($request->all());
        switch ($request->action){
            case 'fitup':
                if($request->inspection == 1 )
                {
                    if($piece->fit_up_complete_date && empty($piece->fit_up_qc_inspect_status)){
                        $piece->fit_up_qc_inspect_status    = $request->inspection;
                        $piece->fitup_qc_inspect_note       = $request->qc_status_notes;
                        $piece->fit_up_qc_inspect_date      = Carbon::now()->toDateTimeString();
                        $piece->fit_up_qc_inspect_by        = Auth::id();
                        if ($request->inspection){
                            $piece->status_id = Status::where('name','Welding')->first()->id;
                        }
                    }
                    else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                }elseif ($request->inspection == 2 )
                {
                    if($piece->fit_up_complete_date && empty($piece->fit_up_qc_inspect_status)){
                        $piece->fit_up_qc_inspect_status    = $request->inspection;
                        $piece->fitup_qc_inspect_note       = $request->qc_status_notes;
                        $piece->fit_up_qc_inspect_date      = Carbon::now()->toDateTimeString();
                        $piece->fit_up_qc_inspect_by        = Auth::id();

                    }
                    else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                }
                elseif ($request->inspection == 3 )
                {
                    if($piece->fit_up_complete_date && empty($piece->fit_up_qc_inspect_status)){
                        $piece->fit_up_qc_inspect_status    = $request->inspection;
                        $piece->fitup_qc_inspect_note       = $request->qc_status_notes;
                        $piece->fit_up_qc_inspect_date      = Carbon::now()->toDateTimeString();
                        $piece->fit_up_qc_inspect_by        = Auth::id();

                    }
                    else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                }
                elseif ( $request->inspection == 4)
                {
                    if($piece->fit_up_complete_date && empty($piece->fit_up_qc_inspect_status)){
                        $piece->fit_up_qc_inspect_status    = $request->inspection;
                        $piece->fitup_qc_inspect_note       = $request->qc_status_notes;
                        $piece->fit_up_complete_date        = null;
                        $piece->fit_up_complete_by          = null;
                        $piece->fit_up_qc_inspect_date      = Carbon::now()->toDateTimeString();
                        $piece->fit_up_qc_inspect_by        = Auth::id();

                    }
                    else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                }
                break;
            case 'welding':
                if ( $request->inspection == 1 ){
                    if(empty($piece->welding_qc_inspect_status) && $piece->welding_complete_date){
                        $piece->welding_qc_inspect_status   = $request->inspection;
                        $piece->welding_qc_inspect_note     = $request->qc_status_notes;
                        $piece->welding_qc_inspect_date     = Carbon::now()->toDateTimeString();
                        $piece->welding_qc_inspect_by       = Auth::id();
                        if ($request->inspection == 1 ){
                            $piece->is_galvanization_required   = $request->has('galvanization')?true:false;
                            $piece->status_id = $request->has('galvanization')?Status::where('name','Galvanization')->first()->id:Status::where('name','Painting')->first()->id;
                        }
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Welding operation is already complete or incorrect action performed'
                        ];
                    }
                }
                elseif( $request->inspection == 2 )
                {
                    if(empty($piece->welding_qc_inspect_status) && $piece->welding_complete_date){
                        $piece->welding_qc_inspect_status    = $request->inspection;
                        $piece->welding_inspect_note       = $request->qc_status_notes;
                        $piece->welding_qc_inspect_date     = Carbon::now()->toDateTimeString();
                        $piece->welding_qc_inspect_by       = Auth::id();

                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Welding operation is already complete or incorrect action performed'
                        ];
                    }
                }elseif ($request->inspection == 3 )
                {
                    if($piece->welding_complete_date && empty($piece->welding_qc_inspect_status)){
                        $piece->welding_qc_inspect_status    = $request->inspection;
                        $piece->welding_qc_inspect_note       = $request->qc_status_notes;
                        $piece->welding_qc_inspect_date      = Carbon::now()->toDateTimeString();
                        $piece->welding_qc_inspect_by        = Auth::id();

                    }
                    else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up operation is already complete or incorrect action performed'
                        ];
                    }
                }
                elseif( $request->inspection == 4 )
                {
                    if(empty($piece->welding_qc_inspect_status) && $piece->welding_complete_date){
                        $piece->welding_qc_inspect_status   = null;
                        $piece->welding_complete_date       = null;
                        $piece->welding_complete_by         = null;
                        $piece->welding_qc_inspect_date     = Carbon::now()->toDateTimeString();
                        $piece->welding_qc_inspect_by       = Auth::id();

                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Welding operation is already complete or incorrect action performed'
                        ];
                    }
                }

                break;
            case 'galvanization':
                if(empty($piece->galvanization_qc_inspect_status) && $piece->is_galvanization_required && $piece->galvanization_complete_date){
                    $piece->galvanization_qc_inspect_status = $request->inspection;
                    $piece->galvanization_qc_inspect_date   = Carbon::now()->toDateTimeString();
                    $piece->galvanization_qc_inspect_by     = Auth::id();
                    if ($request->inspection){
                        $piece->status_id = Status::where('name','Painting')->first()->id;
                    }
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Galvanization operation is already complete or incorrect action performed'
                    ];
                }
                break;
            case 'paint':
                if($piece->painting_complete_date && empty($piece->painting_qc_inspect_status)){
                    $piece->painting_qc_inspect_status  = $request->inspection;
                    $piece->painting_qc_inspect_date    = Carbon::now()->toDateTimeString();
                    $piece->painting_qc_inspect_by      = Auth::id();
                    if ($request->inspection){
                        $piece->status_id = Status::where('name','Delivery')->first()->id;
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
        }
        $data['building'] = $piece->mark->building()->with('zone.job.contract.customer')->first();
        $eqBuilder = Piece::whereHas('mark.building',function($query) use ($data){
            $query->where('id' ,$data['building']->id);
        })->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status','QcStatus']);
        if($request->status_id ){
            $eqBuilder->where('status_id' ,$request->status_id);
        }
        $data['pieces'] = $eqBuilder->get();
        $data['status'] = $request->status_id?Status::find($request->status_id)->name:'All';
        return response()->json($data);
    }

}
