<?php

namespace Modules\Production\Http\Controllers;

use App\AccessoryStore4;
use Carbon\Carbon;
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
//        $product_projects = DB::connection('mysql4')->table('product_projects')->where('id' , '<' , 1010)->get();
        $accessories = DB::connection('mysql3')->table('products_content')
            ->join('metal_allocation' ,'metal_allocation.pro_id' , '=' , 'products_content.id' )
            ->join('non_metal_allocation' ,'non_metal_allocation.pro_id' , '=' , 'products_content.id' )
            ->where(function ($query) use ($delivery) {
                $query->where('metal_allocation.project_number', $delivery->job->project_id)->where('metal_allocation.count_of_pro', '>', 0);
            })
//            ->orWhere(function ($query) use ($delivery) {
//                $query->where('non_metal_allocation.project_number', $delivery->job->project_id)->where('non_metal_allocation.count_of_pro', '>', 0);
//            })
            ->orWhere( function ($query){
                $query->where('metal_allocation.project_number' , 1001)->where('metal_allocation.count_of_pro' , '>' , 0);
            })
//            ->orWhere( function ($query){
//                $query->where('non_metal_allocation.project_number' , 1001)->where('non_metal_allocation.count_of_pro' , '>' , 0);
//            })

            ->get();
        dd($accessories,$delivery);
        return view('production::deliveries.pieces' , compact('pageTitle' , 'delivery','qc_statuses','accessories'));
    }

    /**
     * Show piece that related with selected building.
     * @param Request $request
     * @return Response
     */
    public function showPieces(Request $request)
    {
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
