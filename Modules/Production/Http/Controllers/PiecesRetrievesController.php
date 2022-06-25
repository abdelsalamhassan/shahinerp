<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Management\Entities\User;
use Modules\Production\Entities\Retrieve;
use Modules\Production\Entities\Piece;
//use Modules\Production\Entities\Deliver;
use Modules\Production\Entities\PieceRetrieve;

class PiecesRetrievesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle= 'PiecesRetrieves';
        $users= User::where('is_active',true)->latest()->get();
        $delivers= collect([]);
       // $delivers= Deliver::all();
        $pieces= Piece::all();
        $retrieves= Retrieve::latest()->get();
        $piecesRetrieves= PieceRetrieve::with('pieces','deliver','retrieve')->latest()->get();
        return view('production::piecesRetrieves.index',compact('pageTitle','users',
            'delivers','pieces','retrieves','piecesRetrieves'));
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
        // dd($request->input());
        $request->validate([
            'piece_id'    => 'required|exists:vehicles,id',
            'retrieve_id'     => 'required|exists:vehicle_drivers,id',
        //    'deliver_id'     => 'required|exists:vehicle_drivers,id',
        ]);
        $duplicate = PieceRetrieve::where([
            ['piece_id', $request->piece_id],
            ['retrieve_id', $request->retrieve_id],
           // ['deliver_id', $request->deliver_id]
        ])->first();

        if($duplicate){
            return back()->withErrors(['error'=>'You already added this PieceRetrieve before.']);
        }

        $pieceRetrieve = PieceRetrieve::create([
            'piece_id' =>request('piece_id'),
            'retrieve_id'=> request('retrieve_id'),
          //  'deliver_id'=> request('deliver_id'),
            'created_by'=> auth()->user()->id
        ]);

        if ($pieceRetrieve) {
            return back()->with(['success_msg' => 'PieceRetrieve has been created successfully']);
        }
        return back()->withErrors(['msg' => 'Failed to create PieceRetrieve']);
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
        $pageTitle= 'PiecesRetrieves';
        $delivers= collect([]);
        // $delivers= Deliver::all();
        $pieces= Piece::all();
        $retrieves= Retrieve::latest()->get();
        $pieceRetrieve= PieceRetrieve::findOrFail($id);
        return view('production::piecesRetrieves.edit',compact('pageTitle',
            'delivers','pieces','retrieves','pieceRetrieve'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, PieceRetrieve $pieceRetrieve)
    {
        //
        $request->validate([
            'piece_id'    => 'required|exists:vehicles,id',
            'retrieve_id'     => 'required|exists:vehicle_drivers,id',
            //    'deliver_id'     => 'required|exists:vehicle_drivers,id',
        ]);

        if($pieceRetrieve->piece_id == $request->piece_id && $pieceRetrieve->retrieve_id == $request->retrieve_id &&
            $pieceRetrieve->deliver_id == $request->deliver_id){

            return back()->withErrors(['error'=>'You have no changes to be applied to this PiecesRetrieve']);
        }

        $duplicate = PieceRetrieve::where('piece_id',$request->piece_id)->where('retrieve_id',$request->retrieve_id)
                                    ->where('deliver_id', $request->deliver_id)->first();

        if($duplicate){
            return back()->withErrors(['error'=> 'You already added this PiecesRetrieve before.']);
        }

        $pieceRetrieve->piece_id = $request->piece_id;
        $pieceRetrieve->retrieve_id = $request->retrieve_id;
        $pieceRetrieve->deliver = $request->deliver;
        $pieceRetrieve->updated_by= auth()->user()->id;

        if($pieceRetrieve->save()){
            return redirect(route('piecesRetrieves.index'))->with(['success_msg'=>"PiecesRetrieve has been updated"]);
        }

        return back()->withErrors(["error"=>"Failed To Update PiecesRetrieve"])->withInput();

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
        $pieceRetrieve=PieceRetrieve::findOrFail($id);

        if($pieceRetrieve->delete())
        {
            return back()->with('success_msg','PiecesRetrieve has been deleted successfully');
        }
        return back()->withErrors(['error'=>'Failed to delete PiecesRetrieve']);
    }
}
