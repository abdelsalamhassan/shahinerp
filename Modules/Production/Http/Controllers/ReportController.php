<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel;
use Modules\Management\Entities\User;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\QcLog;
use Modules\Production\Entities\Status;

use Modules\Production\Entities\Zone;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Production Reports', 'Read')) {
            abort(403);
        }
        $pageTitle = 'Reports';
        $qc_engineers = User::whereHas('groups',function ($q){
            $q->where('group_name','like','%QC%');
        })->get();
        $foremans = User::whereHas('groups',function ($q){
            $q->where('group_name','like','%Foreman%')->orWhere('group_name' , 'Production Engineer')->orWhere('group_name' , 'Production Manager');
        })->get();
        $users = User::where('is_active',1)->get();
        $statuses = Status::whereNotIn('name', ['Storing'])->get();
        $jobs = Job::with('zones.buildings', 'contract')->latest()->get();
        return view('production::reports.index', compact('pageTitle','qc_engineers','users','statuses','foremans','jobs'));
    }

    public function QcReport(Request $request)
    {
        if (!Auth::user()->hasPermission('QC Reports', 'Read')) {
            abort(403);
        }
        $start_date = Carbon::parse($request->start_date);
        $end_date = Carbon::parse($request->end_date)->endOfDay();


        $pieces = QcLog::where('item_type' , 'Piece')->whereBetween('created_at', [$start_date, $end_date])->with('qcBy','pieces.mark','qcStatus')->get();

      if ($request->qc_engineer_id != 'all' && $request->status_id == 'all')
        {
            $pieces = $pieces->where('qc_by_id',$request->qc_engineer_id);

        }elseif ($request->qc_engineer_id == 'all' && $request->status_id != 'all')
        {
            switch ($request->status_id) {
                case 'all': $pieces ;break;
                case 1: $pieces =  $pieces->where('status','preparation'); break;
                case 2: $pieces =  $pieces->where('status','fitup'); break;
                case 3: $pieces =  $pieces->where('status','welding'); break;
                case 4: $pieces = $pieces->where(function ($query) {$query->where('status', 'galvanization_send')->orWhere('status', 'galvanization_receive'); }) ;break;
                case 5: $pieces =  $pieces->where('status','paint'); break;
                case 6: $pieces =  $pieces->where('status','packing'); break;
                case 7: $pieces =  $pieces->where('status','storing'); break;
                case 8: $pieces =  $pieces->where('status','shipping'); break;
                case 9:
                case 10: $pieces =  $pieces->where('status','delivery'); break;
                case 'return':  $pieces->where('status','return'); break;
                default: return back()->withErrors(['error_msg' => 'Invalid status ID']);
            }
        }elseif ($request->qc_engineer_id != 'all' && $request->status_id != 'all')
        {
            switch ($request->status_id) {
                case 'all': $pieces->where('qc_by_id',$request->qc_engineer_id) ;break;
                case 1: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','preparation'); break;
                case 2: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','fitup'); break;
                case 3: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','welding'); break;
                case 4: $pieces = $pieces->where('qc_by_id',$request->qc_engineer_id)
                    ->where(function ($query) {
                        $query->where('status', 'galvanization_send')
                            ->orWhere('status', 'galvanization_receive');
                    }) ;break;
                case 5: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','paint'); break;
                case 6: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','packing'); break;
                case 7: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','storing'); break;
                case 8: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','shipping'); break;
                case 9:
                case 10: $pieces =  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','delivery'); break;
                case 'return':  $pieces->where('qc_by_id',$request->qc_engineer_id)->where('status','return'); break;
                default: return back()->withErrors(['error_msg' => 'Invalid status ID']);
            }
        }


        $totalWeight = collect($pieces)->sum(function ($piece) {
            return $piece['pieces']['mark']['weight'];
        });
        if ($request->export_xls) {
            $exported_data = [[
                'Piece Mark',
                'QC Man',
                'Check Date',
                'Check Phase',
                'Qc Action',
                'Piece Barcode',
                'Piece Weight',
            ]];
            foreach ($pieces as $piece) {
                $exported_data[] = [
                    $piece->pieces->mark->name,
                    $piece->qcBy->name,
                    $piece->created_at,
                    $piece->status,
                    $piece->qcStatus->status_name_en,
                    $piece->pieces->barcode,
                    $piece->pieces->mark->weight
                ];
            }
            return (Collection::make($exported_data))->downloadExcel('QCReport.xlsx');

        }


        return view('production::reports.qc',compact('start_date','end_date','pieces','totalWeight'));
    }

    public function foremenReport(Request $request)
    {
        if (!Auth::user()->hasPermission('Foremen Reports', 'Read')) {
            abort(403);
        }
        $start_date = Carbon::parse($request->start_date);
        $end_date = Carbon::parse($request->end_date)->endOfDay();

        $prepPiece = Piece::with('mark','preparationUser','preparationArea')
            ->whereBetween('preparation_date', [$start_date, $end_date])
            ->get();

        $fitUpPiece = Piece::with('mark','fitUpUser','fitUpArea')
            ->whereBetween('fit_up_date', [$start_date, $end_date])
            ->get();
        $weldingPiece = Piece::with('mark','weldingUser','weldingArea')
            ->whereBetween('welding_date', [$start_date, $end_date])
            ->get();
        $galvanizationSendPiece= Piece::with('mark','galvanizeSendUser')
            ->whereBetween('galvanize_send_date', [$start_date, $end_date])
            ->get();
        $galvanizationReceivePiece= Piece::with('mark','galvanizeReceiveUser')
            ->orWhereBetween('galvanize_receive_date', [$start_date, $end_date])
            ->get();
        $paintingPiece = Piece::with('mark','paintUser')
            ->whereBetween('paint_date', [$start_date, $end_date])
            ->get();

        $packingPiece = Piece::with('mark','packingUser')
            ->whereBetween('packing_date', [$start_date, $end_date])
            ->get();

        $storingInPiece = Piece::with('mark','storingInUser')
            ->whereBetween('storing_in_date', [$start_date, $end_date])
            ->get();
        $storingOutPiece = Piece::with('mark','storingOutUser')
            ->whereBetween('storing_out_date', [$start_date, $end_date])
            ->get();
        $shippingPiece = Piece::with('mark','shippingUser')
            ->whereBetween('shipping_date', [$start_date, $end_date])
            ->get();
        $deliveryPiece = Piece::with('mark','deliveryUser')
            ->whereBetween('delivery_date', [$start_date, $end_date])
            ->get();
        $returnPiece = Piece::with('mark','returnUser')
            ->whereBetween('return_date', [$start_date, $end_date])
            ->get();

        if ($request->foremen_id != 'all' && $request->status_id != 'all'){
            switch ($request->status_id){
                case 1 :
                    $pieces = $prepPiece->whereNotNull('preparation_date')->where('preparation_by', $request->foremen_id);
                    break;
                case 2 :
                    $pieces = $fitUpPiece->whereNotNull('fit_up_date')->where('fit_up_by', $request->foremen_id);
                    break;
                case 3 :
                    $pieces = $weldingPiece->whereNotNull('welding_date')->where('welding_by', $request->foremen_id);
                    break;
                case 4 :
                    $galvanizationSendPiece = $galvanizationSendPiece->where(function($query) use ($request) {
                        $query->whereNotNull('galvanize_send_date')->where('galvanize_send_by', $request->foremen_id);
                    });
                    $galvanizationReceivePiece = $galvanizationReceivePiece->where(function($query) use ($request) {
                        $query->whereNotNull('galvanize_receive_date')->where('galvanize_receive_by', $request->foremen_id);
                    });
                   $pieces = $galvanizationSendPiece->concat($galvanizationReceivePiece);
                    break;
                case 5 :
                    $pieces = $paintingPiece->whereNotNull('paint_date')->where('paint_by', $request->foremen_id);
                    break;
                case 6 :
                    $pieces = $packingPiece->whereNotNull('packing_date')->where('packing_by', $request->foremen_id);
                    break;
                case 8 :
                    $pieces = $shippingPiece->whereNotNull('shipping_date')->where('shipping_by', $request->foremen_id);
                    break;
                case 9 :
                    $pieces = $deliveryPiece->whereNotNull('delivery_date')->where('delivery_by', $request->foremen_id);
                    break;
                case 'return' :
                    $pieces = $returnPiece->whereNotNull('return_date')->where('return_by', $request->foremen_id);
                    break;
            }
        }
        else if ($request->foremen_id != 'all' && $request->status_id == 'all'){
            $prepPiece          = $prepPiece->where('preparation_by', $request->foremen_id);
            $fitUpPiece         = $fitUpPiece->where('fit_up_by', $request->foremen_id);
            $weldingPiece       = $weldingPiece->where('welding_by', $request->foremen_id);
            $galvanizationSendPiece = $galvanizationSendPiece->where(function($query) use ($request) {
                $query->where('galvanize_send_by', $request->foremen_id);
            });
            $galvanizationReceivePiece = $galvanizationReceivePiece->where(function($query) use ($request) {
                $query->where('galvanize_receive_by', $request->foremen_id);
            });
            $paintingPiece      = $paintingPiece->where('paint_by', $request->foremen_id);
            $packingPiece       = $packingPiece->where('packing_by', $request->foremen_id);
//            $storingInPiece     = $storingInPiece->where('storing_in_by', $request->foremen_id);
//            $storingOutPiece    = $storingOutPiece->where('storing_out_by', $request->foremen_id);
            $shippingPiece      = $shippingPiece->where('shipping_by', $request->foremen_id);
            $deliveryPiece      = $deliveryPiece->where('delivery_by', $request->foremen_id);
            $returnPiece        = $returnPiece->where('return_by', $request->foremen_id);

            $pieces = $prepPiece->concat($fitUpPiece)
                ->concat($weldingPiece)
                ->concat($galvanizationSendPiece)
                ->concat($galvanizationReceivePiece)
                ->concat($paintingPiece)
                ->concat($packingPiece)
                ->concat($shippingPiece)
                ->concat($deliveryPiece)
                ->concat($returnPiece);
        }
        else if ($request->foremen_id == 'all' && $request->status_id != 'all'){
            switch ($request->status_id){
                case '1' :
                    $pieces = $prepPiece->whereNotNull('preparation_date');
                    break;
                case '2' :
                    $pieces = $fitUpPiece->whereNotNull('fit_up_date');
                    break;
                case '3' :
                    $pieces = $weldingPiece->whereNotNull('welding_date');
                    break;
                case '4' :
                    $galvanizationSendPiece = $galvanizationSendPiece->where(function($query) use ($request) {
                        $query->wherewhereNotNull('galvanize_send_date');
                    });
                    $galvanizationReceivePiece = $galvanizationReceivePiece->where(function($query) use ($request) {
                        $query->whereNotNull('galvanize_receive_date');
                    });
                    $pieces = $galvanizationSendPiece->concat($galvanizationReceivePiece);
                    break;
                case '5' :
                    $pieces = $paintingPiece->whereNotNull('paint_date');
                    break;
                case '6' :
                    $pieces = $packingPiece->whereNotNull('packing_date');
                    break;
                case '8' :
                    $pieces = $shippingPiece->whereNotNull('shipping_date');
                    break;
                case '9' :
                    $pieces = $deliveryPiece->whereNotNull('delivery_date');
                    break;
                case 'return' :
                    $pieces = $returnPiece->whereNotNull('return_date');
                    break;
            }
        }
        else if ($request->foremen_id == 'all' && $request->status_id == 'all'){
            $pieces = $prepPiece->concat($fitUpPiece)
                ->concat($weldingPiece)
                ->concat($galvanizationSendPiece)
                ->concat($galvanizationReceivePiece)
                ->concat($paintingPiece)
                ->concat($packingPiece)
                ->concat($storingInPiece)
                ->concat($storingOutPiece)
                ->concat($shippingPiece)
                ->concat($deliveryPiece)
                ->concat($returnPiece);
        }


        $totalWeight = collect($pieces)->sum(function ($piece) {
            return $piece['mark']['weight'];
        });

        return view('production::reports.foremen',compact('start_date','end_date','pieces','totalWeight'));
    }

    public function piecesReport(Request $request ,$jobId=null)
    {
        if (!Auth::user()->hasPermission('Pieces Summary Reports', 'Read')) {
            abort(403);
        }
        $colsArray = [DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count")];
        $piecesQuery = DB::table('pieces')//, ,'left'
        ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
            ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
            ->join('zones', 'zones.id', '=', 'buildings.zone_id')
            ->join('jobs', 'jobs.id', '=', 'zones.job_id')
            ->whereNull('pieces.deleted_at')
            ->whereNull('piece_marks.deleted_at')
            ->whereNull('buildings.deleted_at')
            ->whereNull('zones.deleted_at')
            ->whereNull('jobs.deleted_at');


        $colsArray = $this->getArr($request, $piecesQuery, $colsArray);

        $total_pieces_count =$piecesQuery->count();
        $total_fitup_welding_pieces_count =(clone $piecesQuery)->where('is_fitup', true)->count();
        $total_galv_pieces_count =(clone $piecesQuery)->where('is_galvanized', true)->count();
        $total_paint_pieces_count =(clone $piecesQuery)->where('is_painted', true)->count();
        $acceptedPieces = (clone $piecesQuery)
            ->where(function ($q) {
                $q->whereNull('preparation_qc_status_id')->orWhere('preparation_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('packing_qc_status_id')->orWhere('packing_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('storing_qc_status_id')->orWhere('storing_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
            });
        $statusPieces = (clone $acceptedPieces)
            ->groupBy('status_id')
            ->select(array_merge($colsArray, ['status_id']));

        $qbuilder = DB::table('statuses')->joinSub($statusPieces, 'pieces_totals', function ($join) {
            $join->on('statuses.id', '=', 'pieces_totals.status_id');
        }, null, null, 'left')
            ->select('statuses.name', DB::raw('coalesce(total_weight,0) As total_weight'), DB::raw("coalesce(pieces_count,0) as pieces_count"))
            ->whereNotIn('name', ['Storing'])
            ->orderBy('statuses.id', 'asc');

        /**********         get total piece count and weight in rejected status    **********/
        $rejectedQBuilder = (clone $piecesQuery)->where(function ($query) {
            $query->where('preparation_qc_status_id', '=', 2)
                ->orWhere('fit_up_qc_status_id', '=', 2)
                ->orWhere('welding_qc_status_id', '=', 2)
                ->orWhere('galvanize_send_qc_status_id', '=', 2)
                ->orWhere('galvanize_receive_qc_status_id', '=', 2)
                ->orWhere('paint_qc_status_id', '=', 2)
                ->orWhere('packing_qc_status_id', '=', 2)
                ->orWhere('storing_qc_status_id', '=', 2)
                ->orWhere('delivery_qc_status_id', '=', 2)
                ->orWhere('return_qc_status_id', '=', 2);
        })
            ->select($colsArray);
        /**********         get total piece count and weight when piece need galvanization    **********/
        $statuses_is_galv = (clone $statusPieces)->where('is_galvanized', 1)/*->orWhere('is_preGalvanized', 1)*/->get();

        $preparationQB = (clone $acceptedPieces)->where('status_id', '>', 1)->select($colsArray);
        $preparationQCQB = (clone $acceptedPieces)->where('status_id', 1)->whereNotNull('preparation_date')->whereNull('preparation_qc_date')->select($colsArray);
        $fitupQB = (clone $acceptedPieces)->where('is_fitup', 1)->where('status_id', '>', 2)->select($colsArray);
        $fitupQCQB = (clone $acceptedPieces)->where('status_id', 2)->whereNotNull('fit_up_date')->whereNull('fit_up_qc_date')->select($colsArray);

        $weldingQB = (clone $acceptedPieces)->where('is_fitup', 1)->where('status_id', '>', 3)->select($colsArray);
        $weldingQCQB = (clone $acceptedPieces)->where('status_id', 3)->whereNotNull('welding_date')->whereNull('welding_qc_date')->select($colsArray);

        $galvanizedQB = (clone $acceptedPieces)->where('is_galvanized', 1)/*->orWhere('is_preGalvanized', 1)*/->where('status_id', '>', 4)->select($colsArray);
        $galvanizedSendQCQB = (clone $acceptedPieces)->where('is_galvanized', 1)->where('status_id', 4)
            ->whereNotNull('galvanize_send_date')->whereNull('galvanize_send_qc_date')->select($colsArray);
        $galvanizedReceiveQCQB = (clone $acceptedPieces)->where('is_galvanized', 1)->where('status_id', 4)
            ->whereNotNull('galvanize_send_qc_date')->whereNotNull('galvanize_receive_date')
            ->whereNull('galvanize_receive_qc_date')->select($colsArray);

        $paintQB = (clone $acceptedPieces)->where('is_painted', 1)->where('status_id', '>', 5)->select($colsArray);
        $paintQCQB = (clone $acceptedPieces)->where('is_painted', 1)->where('status_id', 5)
            ->whereNotNull('paint_date')->whereNull('paint_qc_date')->select($colsArray);

        $packingQB = (clone $acceptedPieces)->where('status_id', '>', 6)->select($colsArray);

        $shippingQB = (clone $acceptedPieces)->where('status_id', '>', 8)->select($colsArray);

        $deliveryQB = (clone $acceptedPieces)->where('status_id', 10)->select($colsArray);
        $deliveryQCQB = (clone $acceptedPieces)->where('status_id', 9)->whereNotNull('delivery_date')->whereNull('delivery_qc_date')->select($colsArray);

        $statuses = $qbuilder->get();
        $statuses_rejected = $rejectedQBuilder->get();
        $rejectedTotalWeight = $statuses_rejected->sum('total_weight');
        $total_piece = $statuses->sum('pieces_count');
        $galvanized_pieces_count = $statuses_is_galv->sum('pieces_count');
        $total_pro_pieces_weight =$piecesQuery->sum('weight');

       $pieces_report_array = [ 'preparationWeight' => $preparationQB->get()->sum('total_weight'),
           'fitUpWeight' => $fitupQB->get()->sum('total_weight'),
           'weldingWeight' => $weldingQB->get()->sum('total_weight'),
           'galvanizedWeight' => $galvanizedQB->get()->sum('total_weight'),
           'paintWeight' => $paintQB->get()->sum('total_weight'),
           'packingWeight' => $packingQB->get()->sum('total_weight'),
           'shippingWeight' => $shippingQB->get()->sum('total_weight'),
           'deliveryWeight' => $deliveryQB->get()->sum('total_weight'),
           'rejectedWeight' => $rejectedTotalWeight,
           'rejectedTotalWeight' => $rejectedTotalWeight,
           'Preparation' => ($preparationQB->count() * 100) / $total_piece,
           'preparationQB' => $preparationQB->count(),
           'preparationQCQB' => $preparationQCQB->count(),
           'fitupQB' => $fitupQB->count(),
           'fitupQCQB' => $fitupQCQB->count(),
           'weldingQB' => $weldingQB->count(),
           'weldingQCQB' => $weldingQCQB->count(),
           'galvanizedQB' => $galvanizedQB->count(),
           'galvanizedSendQCQB' => $galvanizedSendQCQB->count(),
           'galvanizedReceiveQCQB' => $galvanizedReceiveQCQB->count(),
           'paintQB' => $paintQB->count(),
           'paintQCQB' => $paintQCQB->count(),
           'packingQB' => $packingQB->count(),
           'shippingQB' => $shippingQB->count(),
           'deliveryQB' => $deliveryQB->count(),
           'deliveryQCQB' => $deliveryQCQB->count(),
       ];

        return view('production::reports.summaryPieces',compact('statuses','total_pieces_count','total_fitup_welding_pieces_count','total_galv_pieces_count','total_paint_pieces_count','total_pro_pieces_weight','pieces_report_array'));
    }

    public function piecesSummaryDetailsReport(Request $request , $jobId=null )
    {
//        dd('Coming Soon...');
        if (!Auth::user()->hasPermission('Pieces Summary Details Reports', 'Read')) {
            abort(403);
        }

        $colsArray = [DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count")];
        $piecesQuery = DB::table('pieces')//, ,'left'
            ->select('piece_marks.*',
            'profile_names.name AS profile_name', 'profile_sizes.name AS profile_size', 'lengths.value AS length_value',
            DB::raw('COUNT(pieces.id) AS pieces_count'),
            DB::raw('SUM(piece_marks.weight) AS total_weight'),
            DB::raw('CASE WHEN pieces.preparation_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_prep_count'),
            DB::raw('CASE WHEN pieces.preparation_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_prep_weight'),

            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_fitup = 1 AND pieces.fit_up_qc_date IS NOT NULL THEN pieces.id END) END AS complete_fitup_count'),
            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_fitup = 1 AND pieces.fit_up_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_fitup_weight'),

            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_fitup = 1 AND pieces.welding_qc_date IS NOT NULL THEN pieces.id END) END AS complete_welding_count'),
            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_fitup = 1 AND pieces.welding_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_welding_weight'),

            DB::raw('CASE WHEN piece_marks.is_galvanized = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_galvanized = 1
            AND pieces.galvanize_send_qc_date IS NOT NULL AND pieces.galvanize_receive_qc_date IS NOT NULL THEN pieces.id END) END AS complete_galvanization_count'),

            DB::raw('CASE WHEN piece_marks.is_galvanized = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_galvanized = 1
            AND pieces.galvanize_send_qc_date IS NOT NULL AND pieces.galvanize_receive_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_galvanization_weight'),

            DB::raw('CASE WHEN piece_marks.is_painted = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_painted = 1 AND pieces.paint_qc_date IS NOT NULL THEN pieces.id END) END AS complete_paint_count'),
            DB::raw('CASE WHEN piece_marks.is_painted = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_painted = 1 AND pieces.paint_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_paint_weight'),

            DB::raw('CASE WHEN pieces.packing_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_packing_count'),
            DB::raw('CASE WHEN pieces.packing_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_packing_weight'),

            DB::raw('CASE WHEN pieces.shipping_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_shipping_count'),
            DB::raw('CASE WHEN pieces.shipping_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_shipping_weight'),

            DB::raw('CASE WHEN pieces.delivery_qc_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_delivery_count'),
            DB::raw('CASE WHEN pieces.delivery_qc_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_delivery_weight')
        )
        ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
            ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
            ->join('zones', 'zones.id', '=', 'buildings.zone_id')
            ->join('jobs', 'jobs.id', '=', 'zones.job_id')
            ->join('profile_names', 'piece_marks.profile_name_id', '=', 'profile_names.id')
            ->join('profile_sizes', 'piece_marks.profile_size_id', '=', 'profile_sizes.id')
            ->join('lengths', 'piece_marks.length_id', '=', 'lengths.id')
            ->whereNull('pieces.deleted_at')
            ->whereNull('piece_marks.deleted_at')
            ->whereNull('buildings.deleted_at')
            ->whereNull('zones.deleted_at')
            ->whereNull('jobs.deleted_at')
           /* ->groupBy('piece_marks.id')*/;


        $colsArray = $this->getArr($request, $piecesQuery, $colsArray);

        $piecesGroupByMarkQuery = (clone $piecesQuery)->groupBy('piece_marks.id')->get();

        $total_pieces_count =(clone$piecesQuery)->count();

        $acceptedPieces = (clone $piecesQuery)
            ->where(function ($q) {
                $q->whereNull('preparation_qc_status_id')->orWhere('preparation_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('packing_qc_status_id')->orWhere('packing_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('storing_qc_status_id')->orWhere('storing_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
            })
            ->where(function ($q) {
                $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
            });
        $statusPieces = (clone $acceptedPieces)
            ->groupBy('status_id')
            ->select(array_merge($colsArray, ['status_id']));
        $qbuilder = DB::table('statuses')->joinSub($statusPieces, 'pieces_totals', function ($join) {
            $join->on('statuses.id', '=', 'pieces_totals.status_id');
        }, null, null, 'left')
            ->select('statuses.name', DB::raw('coalesce(total_weight,0) As total_weight'), DB::raw("coalesce(pieces_count,0) as pieces_count"))
            ->whereNotIn('name', ['Storing'])
            ->orderBy('statuses.id', 'asc');

        /**********         get total piece count and weight in rejected status    **********/
        $rejectedQBuilder = (clone $piecesQuery)->where(function ($query) {
            $query->where('preparation_qc_status_id', '=', 2)
                ->orWhere('fit_up_qc_status_id', '=', 2)
                ->orWhere('welding_qc_status_id', '=', 2)
                ->orWhere('galvanize_send_qc_status_id', '=', 2)
                ->orWhere('galvanize_receive_qc_status_id', '=', 2)
                ->orWhere('paint_qc_status_id', '=', 2)
                ->orWhere('packing_qc_status_id', '=', 2)
                ->orWhere('storing_qc_status_id', '=', 2)
                ->orWhere('delivery_qc_status_id', '=', 2)
                ->orWhere('return_qc_status_id', '=', 2);
        })
            ->select($colsArray);

        $preparationQB = (clone $acceptedPieces)->where('status_id', '>', 1)->select($colsArray);
        $preparationQCQB = (clone $acceptedPieces)->where('status_id', 1)->whereNotNull('preparation_date')->whereNull('preparation_qc_date')->select($colsArray);
        $fitupQB = (clone $acceptedPieces)->where('is_fitup', 1)->where('status_id', '>', 2)->select($colsArray);
        $weldingQB = (clone $acceptedPieces)->where('is_fitup', 1)->where('status_id', '>', 3)->select($colsArray);
        $galvanizedQB = (clone $acceptedPieces)->where('is_galvanized', 1)/*->orWhere('is_preGalvanized', 1)*/->where('status_id', '>', 4)->select($colsArray);
        $paintQB = (clone $acceptedPieces)->where('is_painted', 1)->where('status_id', '>', 5)->select($colsArray);
        $packingQB = (clone $acceptedPieces)->where('status_id', '>', 6)->select($colsArray);
        $shippingQB = (clone $acceptedPieces)->where('status_id', '>', 8)->select($colsArray);
        $deliveryQB = (clone $acceptedPieces)->where('status_id', 10)->select($colsArray);

        $statuses = $qbuilder->get();
        $statuses_rejected = $rejectedQBuilder->get();
        $rejectedTotalWeight = $statuses_rejected->sum('total_weight');
        $total_piece = $statuses->sum('pieces_count');
        $total_pro_pieces_weight =(clone$piecesQuery)->sum('weight');

        $fitUpWeight = $fitupQB->get()->sum('total_weight');
        $weldingWeight = $weldingQB->get()->sum('total_weight');
        $paintWeight = $paintQB->get()->sum('total_weight');
        $deliveryWeight = $deliveryQB->get()->sum('total_weight');

        $pieces_report_array = [
            'preparationWeight' => $preparationQB->get()->sum('total_weight'),
            'fitUpWeight' => $fitupQB->get()->sum('total_weight'),
            'weldingWeight' => $weldingQB->get()->sum('total_weight'),
            'galvanizedWeight' => $galvanizedQB->get()->sum('total_weight'),
            'paintWeight' => $paintQB->get()->sum('total_weight'),
            'packingWeight' => $packingQB->get()->sum('total_weight'),
            'shippingWeight' => $shippingQB->get()->sum('total_weight'),
            'deliveryWeight' => $deliveryQB->get()->sum('total_weight'),
            'rejectedWeight' => $rejectedTotalWeight,
            'rejectedTotalWeight' => $rejectedTotalWeight,
            'Preparation' => ($preparationQB->count() * 100) / $total_piece,
            'preparationQB' => $preparationQB->count(),
            'preparationQCQB' => $preparationQCQB->count(),
            'fitupQB' => $fitupQB->count(),
            'weldingQB' => $weldingQB->count(),
            'galvanizedQB' => $galvanizedQB->count(),
            'paintQB' => $paintQB->count(),
            'packingQB' => $packingQB->count(),
            'shippingQB' => $shippingQB->count(),
            'deliveryQB' => $deliveryQB->count(),
        ];

        $buildingName = '';
        $release_date = '';
        $projectName =Job::where('id', $request->job_id)->with(['contract.customer',])->first();
       if ($request->building_id) {
           $release_date = Building::where('id', $request->building_id)->pluck('created_at')->first()->toDateString();
           $building = Building::where('id', $request->building_id)->select('name')->first();
           $buildingName = $building->name;
        } else if ($request->zone_id) {
           $release_date = Zone::where('id', $request->zone_id)->pluck('created_at')->first()->toDateString();
           $buildingName = Zone::where('id', $request->zone_id)->select('name')->first();
            $buildingName = '';
        } else if ($request->job_id) {
           $buildingName = '';
            $release_date = Job::where('id', $request->job_id)->pluck('created_at')->first()->toDateString();
        }

        if ($request->exportSummary_xls) {
//            dd('Welcome to Excel');
            $fitupTotalBAL =0 ;
            $weldingTotalBAL = 0;
            $paintTotalBAL = 0;
            $deliveryTotalBAL = 0;

            $header = [
                    [
                        'AL SHAHIN CO.',
                        'FOR METAL INDUSTRIES LTD.',
                        '',
                        'P.O. BOX 99 RIYADH 11383',
                        ', SAUDI ARABIA',
                        ''
                    ],
                    [
                        '',
                        '',
                        'ASSEMBLY LIST',
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                        ''
                    ],
                    [
                        'CLIENT :',
                        $projectName->contract->customer->Name,
                        'DATE : ',
                        $release_date,
                        '',
                        '',
                        '',
                        '',
                        ''
                    ],
                    [
                        'JOB NO.:',
                        $projectName->contract->Name,
                        'REVISION: ',
                        '00',
                        '',
                        '',
                        '',
                    ],
                [
                    'PROJECT :',
                    ($buildingName),
                   'DETAILER: AMI',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    ''
                ]
            ];
            $table_headings = [
                'Mark',
                'Qty',
                'name',
                'Profile',
                'Length',
                'Area',
                'WT.(KG)',
                'FitUp',
//                'BAL',
                'Welding',
//                'BAL',
                'Painting',
//                'BAL',
                'Delivery',
//                'BAL',
            ];
            $table_data = [];

        foreach ($piecesGroupByMarkQuery as $mark) {
//            $fitupWeightBalance = $mark->is_fitup ? ($mark->total_weight - floatval($mark->complete_fitup_weight)) : '';
//            $weldingWeightBalance = $mark->is_fitup ? ($mark->total_weight - floatval($mark->complete_welding_weight)) : '';
//            $paintWeightBalance = $mark->is_painted ? ($mark->total_weight - floatval($mark->complete_paint_weight)) : '';
//            $deliveryWeightBalance =  ($mark->total_weight - floatval($mark->complete_delivery_weight));

            //            $fitupTotalBAL += $fitupWeightBalance;
            //            $weldingTotalBAL +=$weldingWeightBalance;
            //            $paintTotalBAL += $paintWeightBalance;
            //            $deliveryTotalBAL += $mark->total_weight - floatval($mark->complete_delivery_weight);

            $table_data[] = [
                $mark->name,
                $mark->pieces_count,
                $mark->profile_name,
                $mark->profile_size,
                $mark->length_value,
                $mark->area,
                $mark->total_weight,
                $mark->complete_fitup_weight,
//                $fitupWeightBalance,
                $mark->complete_welding_weight,
//                $weldingWeightBalance,
                $mark->complete_paint_weight,
//                $paintWeightBalance,
                $mark->complete_delivery_weight,
//                $deliveryWeightBalance,
            ];

        }
        $calTotal = [
            '',
            $total_pieces_count,
            '',
            '',
            '',
            '',
            $total_pro_pieces_weight,
            $fitUpWeight,
//            $fitupTotalBAL,
            $weldingWeight,
//            $weldingTotalBAL,
            $paintWeight,
//            $paintTotalBAL,
            $deliveryWeight,
//            $deliveryTotalBAL,

        ];
        $exported_data = collect()
            ->push($header)
            ->push($table_headings)
            ->push($table_data)
            ->push($calTotal);

        $exported_data = array_merge($header, [$table_headings], $table_data, [$calTotal]);
        return (Collection::make($exported_data))->downloadExcel('markReport.xlsx');
        }

        dd($piecesGroupByMarkQuery , $qbuilder->get());

        return view('production::reports.summaryDetails',compact('piecesGroupByMarkQuery'));


    }

    /**
     * @param Request $request
     * @param \Illuminate\Database\Query\Builder $piecesQuery
     * @param array $colsArray
     * @return array
     */
    public function getArr(Request $request, \Illuminate\Database\Query\Builder $piecesQuery, array $colsArray): array
    {
        if ($request->mark_id) {
            $piecesQuery->groupBy('mark_id');
            $piecesQuery->Where('mark_id', $request->mark_id);
            $colsArray[] = 'mark_id';
        } elseif ($request->building_id) {
            $piecesQuery->groupBy('building_id');
            $piecesQuery->Where('building_id', $request->building_id);
            $colsArray[] = 'building_id';

        } else if ($request->zone_id) {
            $piecesQuery->groupBy('zone_id');
            $piecesQuery->Where('zone_id', $request->zone_id);
            $colsArray[] = 'zone_id';
        } else if ($request->job_id) {
            $piecesQuery->groupBy('job_id');
            $piecesQuery->Where('job_id', $request->job_id);
            $colsArray[] = 'job_id';
        }
        return $colsArray;
    }


}
