<?php

namespace Modules\Production\Http\Controllers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Retrieve;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Status;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\PieceRetrieve;

class PiecesRetrievesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Retrieve $retrieve)
    {
        $pageTitle      = 'PiecesRetrieves';
        $retrieve->load(['job.deliveries','piecesRetrieves']);
        return view('production::piecesRetrieves.index',compact('pageTitle','retrieve'));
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
    public function store(Request $request ,Retrieve $retrieve)
    {
//        dd($request->input());
        $request->validate([
            'delivery_id'    => 'bail|required|integer|exists:deliveries,id',
            'piece_id'      => 'required|array',
            'piece_id.*'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use($retrieve){
                    $piece_exists = Piece::whereHas('status',function(Builder $query){
                            $query->where('name','Delivered');
                        })->whereHas('deliveries',function(Builder $query) use($retrieve){
                            $query->where('delivery_id',request('delivery_id'));
                        })->whereDoesntHave('piecesRetrieves.retrieve',function(Builder $query){
                             $query->where('is_saved',false);
                        })->find($value);

                    if(! $piece_exists){
                        $fail('Some pieces do not exist');
                    }
                }
            ]
        ]);
        /*$duplicate = PieceRetrieve::where([
            ['piece_id', $request->piece_id],
            ['deliver_id', $request->deliver_id]
        ])->first();

        if($duplicate){
            return back()->withErrors(['error'=>'You already added this PieceRetrieve before.']);
        }*/

        DB::beginTransaction();
        try {
            foreach ($request->piece_id as $pieceID) {
                $pieceRetrieve = PieceRetrieve::create([
                    'piece_id' => $pieceID,
                    'retrieve_id' => $retrieve->id,
                    'deliver_id' => request('delivery_id'),
                    'created_by' => auth()->user()->id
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
        $pieces= Piece::all();
        $retrieves= Retrieve::latest()->get();
       //dd($pieces);

        $delivers= Delivery::with('job')->latest()->get();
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
        $request->validate([
            //'piece_id'    => 'required|exists:pieces,id',
            'deliver_id'     => 'required|exists:deliveries,id',
            'piece_id'    => 'required|exists:pieces,id',
        ]);

        if($pieceRetrieve->piece_id == $request->piece_id && $pieceRetrieve->deliver_id == $request->deliver_id)
        {

            return back()->withErrors(['error'=>'You have no changes to be applied to this PiecesRetrieve']);
        }

        $duplicate = PieceRetrieve::where('piece_id',$request->piece_id)->where('deliver_id', $request->deliver_id)->first();

        if($duplicate)
        {
            return back()->withErrors(['error'=> 'You already added this PiecesRetrieve before.']);
        }

        $pieceRetrieve->piece_id = $request->piece_id;
        $pieceRetrieve->deliver_id = $request->deliver_id;
        $pieceRetrieve->updated_by= auth()->user()->id;

        if($pieceRetrieve->save()){
            return redirect(route('piecesRetrieves.index',$pieceRetrieve->retrieve->id))->with(['success_msg'=>"PiecesRetrieve has been updated"]);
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
        $pieceRetrieve= PieceRetrieve::findOrFail($id);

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
        $pieces = Delivery::find($request->deliver_id)->pieces()->with(['mark.profileName','mark.profileSize','mark.building','status'])
                ->whereHas('status',function(Builder $query){
                    $query->where('name','Delivered');
                })->whereDoesntHave('piecesRetrieves.retrieve',function(Builder $query){
                     $query->where('is_saved',false);
                })->get();
        return response()->json($pieces);//->where('status_id',7)->get());
    }


}
