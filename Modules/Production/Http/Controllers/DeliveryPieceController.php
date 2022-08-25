<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Delivery;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Zone;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\QcStatus;

use PhpParser\Node\Stmt\TryCatch;

class DeliveryPieceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Delivery $delivery)
    {
        $delivery->load('job.zones','pieces.mark','job.contract');
        $pageTitle  = 'Deliveries Pieces';
        $qc_statuses = QcStatus::all();

        return view('production::deliveries.pieces' , compact('pageTitle' , 'delivery','qc_statuses'));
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

//Show piece that related with selected building
    public function showPieces(Request $request)
    {
        $request->validate([
            'building_id'        => 'required|integer|exists:buildings,id',
        ]);

        $showPieace = Piece::with(['mark.profileName','mark.profileSize'])->whereHas('mark' , function($query) use($request){
            $query->where('building_id' , $request->building_id);
        })->whereDoesntHave('deliveries',function($query){
            // $query->where('is_saved',false);
        })->where('status_id',6)->get();
        return response()->json( $showPieace ) ;
    }



    public function store(Request $request, Delivery $delivery)
    {
        if($delivery->created_by!=Auth()->id()){
            return back()->withErrors(['error'=>' you Cannot add this piece in this delivery']);
        }
        $request->validate([
            'piece_id'      => 'required|array',
            'piece_id.*'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use($delivery){ 
                    $piece_exists = Piece::whereHas('mark.building.zone.job' , function($query) use($value,$delivery){
                        $query->where('id' , $delivery->job->id);
                    })->where('status_id',6)->find($value);

                    if(! $piece_exists) {                        
                        $fail('Some pieces do not exist');
                    }
                }
            ]
        ]);
        try {
            $delivery->pieces()->attach($request->piece_id);
            return back()->with(['success_msg'=>'pieces have been added to delivery successfully']);
        } catch (\Exception $ex) {
            return back()->withErrors(['error'=>'Failed to add pieces to delivery']);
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
    // public function editQcStatus($id)
    // {
    //     $pageTitle  = "Edit Piece Status";
    //     // $delivery   = Delivery::findOrFail($id);
    //     $piece      = Piece::findOrFail($id);
    //     $status     = QcStatus::get();
   

    //     return view('production::deliveries.editQcStatus' , compact('pageTitle' ,'status' , 'piece'));
    // }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    // public function updatePiecesStatus(Request $request, Piece $piece)
    // {
       
    //     $request->validate([
    //         'status' => 'required|string',
    //         'notes'  =>'required|string'
    //     ]);
    //     // delivery_qc_status_id  = $request->status;
    //     // delivery_notes         = $request->notes;
    //     // $delivery->pieces()->update([
    //     //     'delivery_qc_status_id' => $request->status,
    //     //     'delivery_notes'        => $request->notes
    //     // ]); 
    //     $piece->update([
    //         'delivery_qc_status_id' => $request->status,
    //         'delivery_notes'        => $request->notes
    //     ]); 
    //     if($piece->save())
    //     {
    //         $dv = $piece->deliveries()->latest()->first();
    //         return redirect()->route('deliveriesPieces.index',$dv->id)->with(['success_msg'=>'Status has been updated successfully']);
    //     }
        
    //     return back()->withErrors(['error'=>'Failed to edit status of piece']);
    // } 

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Delivery $delivery,Piece $piece)
    {
        if($delivery->created_by!=Auth()->id()){
            return back()->withErrors(['error'=>' you Cannot delete this piece in this delivery']);
        }
        try {
            $delivery->pieces()->detach($piece->id);
            return back()->with(['success_msg'=>"Piece has been deleted success"]);
        } catch (\Exception $e) {
            return back()->withErrors(['error'=>"Failed to remove piece from delivery"]);
        }
    }

}
