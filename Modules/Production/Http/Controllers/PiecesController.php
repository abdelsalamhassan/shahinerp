<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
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
        return Building::find($request->building_id)->pieceMarks()->with('pieces','profileName','profileSize')->get();
        //return Piece::with(['mark'=>,'mark.building.zobe.job.contract.customer','mark.profileName','mark.profileSize'])->where($request->building_id)->get();
    }
}
