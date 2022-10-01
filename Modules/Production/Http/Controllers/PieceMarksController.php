<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Piece;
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
        if (!Auth::user()->hasPermission('Piece Marks', 'Read') && !Auth::user()->hasPermission('Piece Marks', 'Create')) {
            abort(403);
        }
        $pageTitle     = "Piece Marks";
        $pieceMarks    = PieceMark::all();
        $buildings     = Building::all();
        $profileNames  = ProfileName::all();
        $profileSizes  = ProfileSize::all();

        return view('production::pieceMarks.index',compact('pageTitle','pieceMarks','buildings','profileNames','profileSizes'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Piece Marks', 'Create')) {
            abort(403);
        }

        $request->validate([
            'building_id'      => 'required|integer|exists:buildings,id',
            'profile_name_id'  => 'required|integer|exists:profile_names,id',
            'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
            // 'piece_mark_name'  => 'required|string|unique:piece_marks,name',
            'name'  => Rule::unique('piece_marks')->where(function ($query) use ($request) {
                return $query->where('building_id', $request->building_id);
            }),
            'length'           => 'required|integer|min:0.01',
            'area'             => 'required|numeric|min:0.01',
            'weight'           => 'required|numeric|min:0.01',
            'is_painted'       => 'sometimes|required|boolean',
            'is_galvanized'    => 'sometimes|required|boolean',
            'is_fitup'         => 'sometimes|required|boolean',
        ]);

        $piecemark = new PieceMark();
        $piecemark ->building_id       = $request->building_id;
        $piecemark ->profile_name_id   = $request->profile_name_id;
        $piecemark ->profile_size_id   = $request->profile_size_id;
        $piecemark -> name             = $request->name;
        $piecemark -> length           = $request->length;
        $piecemark -> area             = $request->area;
        $piecemark -> weight           = $request->weight;
        $piecemark -> is_painted       = $request->is_painted;
        $piecemark -> is_galvanized    = $request->is_galvanized;
        $piecemark -> is_fitup         = $request->is_fitup;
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
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($mark)
    {
        if (!Auth::user()->hasPermission('Piece Marks', 'Update')) {
            abort(403);
        }
        $pageTitle = "Edit Piece Mark";
        $mark    = PieceMark::findOrFail($mark);
        $buildings     = Building::all();
        $profileNames  = ProfileName::all();
        $profileSizes  = ProfileSize::all();
        return view('production::pieceMarks.edit',compact('pageTitle','mark','buildings','profileNames','profileSizes'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $mark)
    {
        if (!Auth::user()->hasPermission('Piece Marks', 'Update')) {
            abort(403);
        }
        $request->validate([
            'building_id'      => 'required|integer|exists:buildings,id',
            'profile_name_id'  => 'required|integer|exists:profile_names,id',
            'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
            'name'  => Rule::unique('piece_marks')->where(function ($query) use ($request) {
                return $query->where('building_id', $request->building_id);
            })->ignore($mark),
            'length'           => 'required|integer|min:0.01',
            'area'             => 'required|numeric|min:0.01',
            'weight'           => 'required|numeric|min:0.01',
            'is_painted'       => 'sometimes|required|boolean',
            'is_galvanized'    => 'sometimes|required|boolean',
            'is_fitup'         => 'sometimes|required|boolean',
        ]);
        $mark    = PieceMark::findOrFail($mark);
        $mark ->building_id       = $request->building_id;
        $mark ->profile_name_id   = $request->profile_name_id;
        $mark ->profile_size_id   = $request->profile_size_id;
        $mark -> name             = $request->name;
        $mark -> length           = $request->length;
        $mark -> area             = $request->area;
        $mark -> weight           = $request->weight;
        $mark -> is_painted       = $request->is_painted;
        $mark -> is_galvanized    = $request->is_galvanized;
        $mark -> is_fitup         = $request->is_fitup;
        $mark -> updated_by       = Auth::id();
        if($mark->save())
        {
            return redirect('/production/pieceMarks/')->with('success_msg','Piece Mark Editing Successfully');
        }else
        {
            return back()->withErrors(['error_msg'=>'Failed To Edit  Piece Mark']);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($mark)
    {
        if (!Auth::user()->hasPermission('Piece Marks', 'Delete')) {
            abort(403);
        }
       $mark = PieceMark::findOrFail($mark);
       $usedPiece = $mark->pieces;
       if (count($usedPiece) )
       {
           return back()->withErrors(['error_msg' => 'Piece Mark Used Can Not Deleted']);
       }else
       {
           $mark->delete();
           return back()->with(['success_msg' => 'Piece Mark Deleted Successfully']);
       }
    }
    public function getPieceMarksByBuilding(Request $request){
        if (!Auth::user()->hasPermission('Piece Marks', 'Read')) {
            abort(403);
        }
        $request->validate([
            'id'=>'required|integer|exists:piece_marks'
        ]);

        return Building::find($request->id)->pieceMarks;
    }
}
