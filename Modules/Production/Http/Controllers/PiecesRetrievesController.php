<?php

namespace Modules\Production\Http\Controllers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\QcStatus;
use Modules\Production\Entities\Retrieve;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Status;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\PieceRetrieve;
use Illuminate\Support\Facades\Auth;

class PiecesRetrievesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Retrieve $retrieve)
    {
        $pageTitle      = 'PiecesRetrieves';
        $retrieve->load(['job.deliveries','piecesRetrieves.piece.returnQcStatus']);
        $qc_statuses    = QcStatus::all();
        $pieces = $retrieve->piecesRetrieves()->with('piece.returnQcStatus')->get();
        $inCompleteCount= $pieces->where('piece.return_qc_status_id','!=',1)->count();
        $retrieve->load('piecesRetrieves.piece.mark');
        $pieces = $retrieve->piecesRetrieves()->with('piece.mark')->get();
        $retrieve->expected_weight  = $pieces->sum('piece.mark.weight');
        return view('production::piecesRetrieves.index',compact('pageTitle','retrieve','qc_statuses','inCompleteCount'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request ,Retrieve $retrieve)
    {
        if($retrieve->saved_at){
            return back()->with(["error" => "Can't Create new PieceRetrieve for this Retrieve because This Retrieve has been Saved"]);
        }
        if($retrieve->created_by!=Auth::id()){
            return back()->with(["error" => "can't Create new PieceRetrieve"]);
        }
        $request->validate([
            'delivery_id'    => 'bail|required|integer|exists:deliveries,id',
            'piece_id'       => 'required|array',
            'piece_id.*'     => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use($retrieve){
                    $piece_exists = Piece::whereHas('status',function(Builder $query){
                            $query->where('name','Delivered');
                        })->whereHas('deliveries',function(Builder $query) use($retrieve){
                            $query->where('delivery_id',request('delivery_id'));
                        })->whereDoesntHave('piecesRetrieves.retrieve', function($query){
                            $query->whereNull('saved_at');
                        })
                        ->find($value);

                    if(! $piece_exists){
                        $fail('Some pieces do not exist or pieces already added to retrieve');
                    }
                }
            ]
        ]);

        DB::beginTransaction();
        try {

            foreach ($request->piece_id as $pieceID) {
                $pieceRetrieve = PieceRetrieve::create([
                    'piece_id' => $pieceID,
                    'retrieve_id' => $retrieve->id,
                    'deliver_id' => request('delivery_id'),
                    'created_by' => auth()->user()->id,
                ]);
            }

            DB::commit();
            return back()->with(['success_msg' => 'PieceRetrieve has been created successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => 'Failed to create PieceRetrieve']);
        }

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */


    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(PieceRetrieve $pieceRetrieve)
    {
        if($pieceRetrieve->retrieve->saved_at){
            return back()->with(["error" => "Can't Delete this PieceRetrieve for Retrieve because This Retrieve has been Saved"]);
        }
        if($pieceRetrieve->retrieve->created_by!=Auth::id()){
            return back()->with(["error" => "Can't Delete this PieceRetrieve"]);
        }

        if($pieceRetrieve->delete())
        {
            return back()->with('success_msg','PiecesRetrieve has been deleted successfully');
        }
        return back()->withErrors(['error'=>'Failed to delete PiecesRetrieve']);

    }


    public function getDeliveryPieces(Request $request)
    {
        $request->validate([
            'deliver_id'    => 'required|integer|exists:deliveries,id'
        ]);
        $pieces = Delivery::find($request->deliver_id)
        ->pieces()->with(['mark.profileName','mark.profileSize','mark.building','status'])
        ->whereHas('status',function(Builder $query){
            $query->where('name','Delivered');
        })->whereDoesntHave('piecesRetrieves.retrieve', function($query){
            $query->whereNull('saved_at');
        })
        ->get();
        return response()->json($pieces);
    }
}
