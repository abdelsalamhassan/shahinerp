<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;

class PieceMarksController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $buildings     = Building::all();
        $profileNames  = ProfileName::all();
        $profileSizes  = ProfileSize::all();

        return view('production::pieceMarks.index',compact('buildings','profileNames','profileSizes'));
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
        $request->validate([
            'building_id'      => 'required|integer|exists:buildings,id',
            'profile_name_id'  => 'required|integer|exists:profile_names,id',
            'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
            // 'piece_mark_name'  => 'required|string|unique:piece_marks,name',
            'piece_mark_name'  => Rule::unique('piece_marks')->where(function ($query) {
                return $query->where('building_id', $request->building_id);
            }),
            'length'           => 'required|integer|min:1',
            'area'             => 'required|numeric|min:1',
            'weight'           => 'required|numeric|min:1',
        ]);

      
        $piecemark = new PieceMark();
        $piecemark ->building_id       = $request->building_id;
        $piecemark ->profile_name_id   = $request->profile_name_id;
        $piecemark ->profile_size_id   = $request->profile_size_id;
        $piecemark -> name             = $request->piece_mark_name;
        $piecemark -> length           = $request->length;
        $piecemark -> area             = $request->area;
        $piecemark -> weight           = $request->weight;
        $piecemark -> created_by       = Auth::id();
        if($piecemark->save())
        {
            return back()->with('success_msg','New Piece Mark Added Successfully');
        }else
        {
            return back()->withErrors(['error_msg'=>'Failed To Add New Piece Mark']);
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
    public function getPieceMarksByBuilding(Request $request){
        $request->validate([
            'id'=>'required|integer|exists:piece_marks'
        ]);

        return Building::find($request->id)->pieceMarks;
    }
}
