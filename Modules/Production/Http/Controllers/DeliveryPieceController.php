<?php

namespace Modules\Production\Http\Controllers;

use App\AccessoryStore4;
use App\InventoryProject;
use App\Models\AlShahin\ProductProject;
use App\Models\Store4\MetalAllocation;
use App\Models\Store4\MetalOut;
use App\Models\Store4\NonMetalAllocation;
use App\Models\Store4\NonMetalOut;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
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
        dd('Delivery Piece Controller');
        if ((!Auth::user()->hasPermission('Delivery Piece', 'Read')) || (!Auth::user()->hasPermission('Delivery Piece', 'Create'))) {
            abort(403);
        }
        $delivery->load('job.zones','pieces.mark','job.contract');
        $pageTitle  = __('production::production.Deliveries Pieces');


        $pageTitle  = 'Deliveries Pieces';
        $qc_statuses = QcStatus::all();
        $delivery->load('job.zones','pieces.mark','job.contract','metalItems.product','nonMetalItems.product');
        $invProj = InventoryProject::where('project_number',str_replace(' ','', $delivery->job->contract->Name))->first();

//        $metals = MetalAllocation::whereIn('umber',[$invproject_nProj->id,1001])/*->where(function($query) use($invProj){
//            $query->where('project_number'  , $invProj->id)->orWhere('project_number'  , 1001);
//        })*/->where('count_of_pro','>',0)->whereHas('product')->with(['product'])->get();
//        $nonMetals = NonMetalAllocation::whereIn('project_number',[$invProj->id,1001])/*->where(function($query) use($invProj){
//            $query->where('project_number'  , $invProj->id)->orWhere('project_number'  , 1001);
//        })*/->where('count_of_pro','>',0)->whereHas('product')->with(['product'])->get();
////        dd($metals[0] , $nonMetals[0]);
        $metals = MetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->doesntHave('deliveries')->has('product')->with(['product'])->get();

        $nonMetals = NonMetalOut::where('project_number',$invProj->id)->where('count_of_pro','>',0)->doesntHave('deliveries')->has('product')->with(['product'])->get();

        $accesories =  $delivery->metalItems->merge($delivery->nonMetalItems);

//        dd($accesories);


        return view('production::deliveries.pieces' , compact('pageTitle' , 'delivery','qc_statuses','metals','nonMetals','accesories'));
    }

    /**
     * Show piece that related with selected building.
     * @param Request $request
     * @return Response
     */
    public function showPieces(Request $request)
    {
        dd('Doing Nothing');
        if ((!Auth::user()->hasPermission('Delivery Piece', 'Read')) || (!Auth::user()->hasPermission('Delivery Piece', 'Create'))) {
            abort(403);
        }

        $request->validate([
            'building_id'        => 'required|integer|exists:buildings,id',
        ]);

        $showPieace = Piece::with(['mark.profileName','mark.profileSize'])->whereHas('mark' , function($query) use($request){
            $query->where('building_id' , $request->building_id);
        })
        ->where('status_id',7)
        ->where(function($query){
            $query->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id','!=',2);
        })
        ->where(function($qq){
            $qq->whereDoesntHave('deliveries',function($query){
                $query->whereNull('saved_at');
            })->orWhereHas('piecesRetrieves.retrieve' , function($query){
                $query->whereNotNull('saved_at');
            });
        })->get();
        return response()->json( $showPieace );
    }

    /**
     * Store delivery pieces.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request, Delivery $delivery)
    {
        dd('Nothing Here Also');
        if ( !Auth::user()->hasPermission('Delivery Piece', 'Create')) {
            abort(403);
        }
        if($delivery->created_by!=Auth()->id()){
            return back()->withErrors(['error'=>'you Cannot add this piece in this delivery']);
        } else if($delivery->saved_at){
            return back()->withErrors(['error'=>'you Cannot add pieces to saved delivery']);
        }
        $request->validate([
            'piece_id'      => 'required|array',
            'piece_id.*'    => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use($delivery){
                    $piece_exists = Piece::whereHas('mark.building.zone.job' , function($query) use($value,$delivery){
                        $query->where('id' , $delivery->job->id);
                    })->where('status_id',7)->find($value);

                    if(! $piece_exists) {
                        $fail('Some pieces do not exist');
                    }
                }
            ]
        ]);
        DB::beginTransaction();
        try {
            $delivery->pieces()->attach($request->piece_id);
            Piece::whereIn('id',$request->piece_id)->update([
                'delivery_date' => Carbon::now()->toDateTimeString(),
                'delivery_by'   => Auth()->id()
            ]);    // update query -> update colume delivery_date and delivery_by in pieces table with value of delivery_date and delivery_by in delivery table

            DB::commit();
            return back()->with(['success_msg'=>'pieces have been added to delivery successfully']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return back()->withErrors(['error'=>'Failed to add pieces to delivery']);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Delivery $delivery,Piece $piece)
    {

        dd('Destroy Delivery Piece');
        if ( !Auth::user()->hasPermission('Delivery Piece', 'Delete')) {
            abort(403);
        }
        if($delivery->created_by!=Auth()->id()){
            return back()->withErrors(['error'=>' you Cannot delete this piece in this delivery']);
        } else if($delivery->saved_at){
            return back()->withErrors(['error'=>'you Cannot remove pieces from saved delivery']);
        }
        DB::beginTransaction();
        try {
            $delivery->pieces()->updateExistingPivot($piece->id, ['deleted_at'=>Carbon::now()->toDateTimeString()]);//detach($piece->id);

            $piece->update([
                'delivery_date'         => null,
                'delivery_by'           => null
            ]);
            if($piece->delivery_qc_status_id!=2){
                $piece->update([
                    'delivery_qc_status_id' => null,
                    'delivery_qc_date'      => null,
                    'delivery_qc_by'        => null,
                    'delivery_qc_note'      => null
                ]);
            }
            DB::commit();
            return back()->with(['success_msg'=>"Piece has been deleted success"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error'=>"Failed to remove piece from delivery"]);
        }
    }

}
