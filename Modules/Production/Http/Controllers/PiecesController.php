<?php

namespace Modules\Production\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\status;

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
        $dataFiles = [];
//        dd($jobs);
        return view('production::pieces.index',compact('jobs','pageTitle','dataFiles','statuses'));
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
        //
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
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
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
        })->with(['mark.building.zone.job.contract.customer','mark.profileName','mark.profileSize', 'status']);
        if($request->status_id){
            $eqBuilder->where('status_id' ,$request->status_id);
        }
        $pieces = $eqBuilder->get();
        $data = [
            'success'   => true,
            'message'   => "Data Has been retrieved successfully",
            'building'  => $building,
            'pieces'    => $pieces
        ];
        return response()->json($data);
    }

    public function completeAction(Request $request)
    {
        $request->validate([
            'id'    =>'required|integer|exists:pieces',
            'action'=> [
                'required',
                'string',
                Rule::in(['fitup', 'welding', 'galvanization', 'paint', 'delivery'])
            ]
        ]);

        $data=[
            'success'   => true,
            'message'   => 'successfull operation'
        ];

        $piece = Piece::find($request->id);
        switch ($request->action){
            case 'fitup':
                    if(empty($piece->fit_up_complete_date)){
                        $piece->fit_up_complete_date = Carbon::now()->toDateTimeString();
                    }else{
                        $data=[
                            'success'   => false,
                            'message'   => 'Fit-Up process is already complete'
                        ];
                    }
                break;
            case 'welding':
                if(empty($piece->welding_complete_date) && $piece->fit_up_qc_inspect_status){
                    $piece->welding_complete_date = Carbon::now()->toDateTimeString();
                }else{
                    $data=[
                        'success'   => false,
                        'message'   => 'Fit-Up process is already complete'
                    ];
                }
                break;
            case 'galvanization':
                    $piece->fit_up_complete_date = Carbon::now()->toDateTimeString();
                break;
            case 'paint':
                    $piece->fit_up_complete_date = Carbon::now()->toDateTimeString();
                break;
            case 'delivery':
                    $piece->fit_up_complete_date = Carbon::now()->toDateTimeString();
                break;
        }
    }
}
