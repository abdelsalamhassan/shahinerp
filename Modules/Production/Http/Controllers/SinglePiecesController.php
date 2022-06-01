<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Entities\Zone;

class SinglePiecesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        // $pageTitle = 'SinglePiece';
        // $jobs = Job::with('contract')->get();
        // $profileNames = ProfileName::all();
        // $profileSizes = ProfileSize::all();
        // $pieceMarks = PieceMark::all();
        // $buildings = Building::all();
        // $zones = Zone::all();
        // return view('production::singlePiece.index', compact('pageTitle', 'jobs', 'zones', 'profileNames', 'profileSizes', 'pieceMarks', 'buildings'));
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

        // $request->validate([
        //     'job_id'           => 'required|integer|exists:jobs,id',
        //     'zone_id'          => 'required|integer|exists:zones,id',
        //     'building_id'      => 'required|integer|exists:buildings,id',
        //     'piece_mark_id'    => 'required|integer|exists:piece_marks,id',
        //     'quantity'         => 'required|integer|min:1',
        //     'profile_name_id'  => 'required|integer|exists:profile_names,id',
        //     'profile_size_id'  => 'required|integer|exists:profile_sizes,id',
        //     'length'           => 'required|integer|min:1',
        //     'area'             => 'required|numeric|min:1',
        //     'weight'           => 'required|numeric|min:1',
        // ]);

        // $piece_mark_exist = PieceMark::findOrFail($request->piece_mark_id);   
        // DB::beginTransaction();
        // try {
        //         $quantity = intval($request->quantity);
        //         for ($i = 1; $i <= $quantity; $i++) {
        //             $piece = Piece::create([
        //                 'mark_id' => $piece_mark_exist->id,
        //                 'created_by' => auth()->id(),
        //             ]);
        //         }
        //     $piece->save();
        //     DB::commit();
        //     return back()->with('sucess_msg' , 'Pieces Added Successfully');
        //     // return redirect(route('pieces.index'))->with('success_msg', 'Data has been imported successfully');
        // } catch (Exception $e) {
        //     DB::rollBack();
        //     return back()->withErrors(['error_msg' => 'Failed to import data']);
        // }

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
   
}
