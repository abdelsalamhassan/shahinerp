<?php

namespace Modules\Production\Http\Controllers;
use App\InventoryProject;
use App\Models\Store3\BoardContent;
use App\Models\Store3\BoardOut;
use App\Models\Store4\MetalContent;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalContent;
use App\Models\Store4\NonMetalOut;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Packing;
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
    public function index(Retrieve $retrieve)
    {

        if ((!Auth::user()->hasPermission('Retrieve Piece ', 'Read')) || (!Auth::user()->hasPermission('Retrieve Piece ', 'Create')) ) {
            abort(403);
        }
        $pageTitle      = __('production::production.piecesRetrieves');
        $retrieve->load(['job.deliveries'=>function($q){
            $q->whereNotNull('saved_at');
        },'piecesRetrieves.piece.returnQcStatus']);
        $qc_statuses    = QcStatus::all();
        $pieces = $retrieve->piecesRetrieves()->with('piece.returnQcStatus','piece.mark')->get();
        $inCompleteCount= $pieces->where('piece.return_qc_status_id','!=',1)->count();

        $invProj = InventoryProject::where('project_number',str_replace(' ','', $retrieve->job->contract->Name))->first();
        $metals = MetalContent::whereIn('project_number',[$invProj->id,1001])->where('count_of_pro','>',0)
            ->where('id' , 5)
            ->doesntHave('retrieves')->has('product')->with(['product'])
            ->whereDate('entry_date','>=',Carbon::today()->subDay(7)->toDateString())
            ->get();

        $nonMetals = NonMetalContent::whereIn('project_number',[$invProj->id,1001])->where('count_of_pro','>',0)
            ->doesntHave('retrieves')->has('product')->with(['product'])
            ->whereDate('entry_date','>=',Carbon::today()->subDay(7)->toDateString())
            ->get();
        $accesories =  $retrieve->metalItems->merge($retrieve->nonMetalItems);

        $sandwiches = BoardContent::where('project_number',$invProj->id)->where('count_of_pro','>',0)
            ->doesntHave('retrieves')->has('product')->with(['product'])->get();

        $retrieve_sandwiches =  $retrieve->sandwichPanels;
//        dd($retrieve_sandwiches);


        return view('production::piecesRetrieves.index',compact('pageTitle','retrieve','qc_statuses','inCompleteCount','metals','nonMetals','accesories','sandwiches','retrieve_sandwiches'));
    }

    public function store(Request $request ,Retrieve $retrieve)
    {

        if (!Auth::user()->hasPermission('Retrieve Piece ', 'Create') ) {
            abort(403);
        }
        if($retrieve->saved_at){
            return back()->with(["error" => "Can't Create new PieceRetrieve for this Retrieve because This Retrieve has been Saved"]);
        }
        if($retrieve->created_by!=Auth::id()){
            return back()->with(["error" => "can't Create new PieceRetrieve"]);
        }
//        dd($request->all());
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
                        })
                        ->whereDoesntHave('piecesRetrieves.retrieve', function($query){
                            $query->whereNull('saved_at');
                        })
                        ->find($value);
                    if($piece_exists){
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
                    'created_by' => auth()->user()->id
                ]);
            }

            Piece::whereIn('id',$request->piece_id)->update([
                'return_date'           => Carbon::now()->toDateTimeString(),
                'return_by'             => Auth::id(),
                'return_qc_status_id'   =>null,
                'return_qc_date'        =>null,
                'return_qc_by'          =>null,
                'return_qc_note'        =>null
            ]);
            DB::commit();
            return back()->with(['success_msg' => 'PieceRetrieve has been created successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => 'Failed to create PieceRetrieve']);
        }
    }

    public function destroy(PieceRetrieve $pieceRetrieve)
    {
        if ((!Auth::user()->hasPermission('Retrieve Piece ', 'Delete')) ) {
            abort(403);
        }

        if($pieceRetrieve->retrieve->saved_at){
            return back()->with(["error" => "Can't Delete this PieceRetrieve for Retrieve because This Retrieve has been Saved"]);
        }
        if($pieceRetrieve->retrieve->created_by!=Auth::id()){
            return back()->with(["error" => "Can't Delete this PieceRetrieve"]);
        }

        DB::beginTransaction();
        try {
            $update_array = [
                'return_date' => null,
                'return_by' => null
            ];
            if ($pieceRetrieve->piece->return_qc_status_id == 1) {
                $update_arrayy = array_merge($update_array, [
                    'return_qc_status_id' => null,
                    'return_qc_date' => null,
                    'return_qc_by' => null,
                    'return_qc_note' => null
                ]);
            }
            $pieceRetrieve->piece()->update($update_array);
            $pieceRetrieve->delete();
            DB::commit();
            return back()->with('success_msg','PiecesRetrieve has been deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error'=>'Failed to delete PiecesRetrieve']);
        }
    }

    public function getDeliveryPieces(Request $request)
    {

        if (!Auth::user()->hasPermission('Retrieve Piece ', 'Read') ) {
            abort(403);
        }
        $request->validate([
            'deliver_id'    => 'required|integer|exists:deliveries,id'
        ]);

//
//        $pieces = Delivery::find($request->deliver_id)
//        ->pieces()->with(['mark.profileName','mark.profileSize','mark.building','status'])
//        ->whereDoesntHave('piecesRetrieves.retrieve', function($query){
//            $query->whereNull('saved_at');
//        })
//            ->where(function($query){
//            $query->whereHas('status',function(Builder $query){
//                $query->where('name','Delivered');
//            })
//                ->where(function($qq){
//                $qq->whereNull('return_qc_status_id')->orWhere('return_qc_status_id','!=',2);
//            });
//        })
//            ->get();
        $delivery_id = $request->deliver_id;

        $pieces = Piece::whereHas('packing.deliveries', function ($query) use ($delivery_id) {
            $query->where('deliveries.id', $delivery_id);
//           ->whereHas('status', function (Builder $query) {$query->where('name', 'Delivered');})
        })
            ->whereDoesntHave('piecesRetrieves.retrieve', function ($query) {
                $query->whereNull('saved_at');
            })
            ->with(['mark.profileName', 'mark.profileSize', 'mark.building', 'mark.length', 'status'])->where('status_id', 10)->get();
//        dd($pieces);
        return response()->json(['pieces' => $pieces]);

    }


}
