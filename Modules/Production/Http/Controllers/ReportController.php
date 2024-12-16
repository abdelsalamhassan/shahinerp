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
use Modules\Production\Entities\PieceMark;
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
            $q->where('group_name','like','%Foreman%')->orWhere('group_name' , 'Main Steel Packing')->orWhere('group_name' , 'Shipping Supervisor')->orWhere('group_name' , 'Production Engineer')->orWhere('group_name' , 'Production Manager');
        })->get();
        $users = User::where('is_active',1)->get();
        $statuses = Status::whereNotIn('name', ['Storing','Delivery'])->get();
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

        $pieces = DB::table('qc_logs')
            ->select('qc_logs.item_type', 'qc_logs.status', 'qc_logs.created_at AS action_date', 'pieces.barcode',
                'piece_marks.name AS mark_name', 'piece_marks.weight', 'qc_statuses.status_name_en', 'users.name')
            ->leftJoin('pieces', 'pieces.id', '=', 'qc_logs.item_id')
            ->leftJoin('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
            ->leftJoin('qc_statuses', 'qc_statuses.id', '=', 'qc_logs.qc_status_id')
            ->leftJoin('users', 'users.id', '=', 'qc_logs.qc_by_id')
            ->whereNull('qc_logs.deleted_at')
            ->whereBetween('qc_logs.created_at', [$start_date, $end_date]);

      if ($request->qc_engineer_id != 'all' && $request->status_id == 'all')
        {
            $pieces = $pieces->where('qc_by_id',$request->qc_engineer_id)->get();

        }elseif ($request->qc_engineer_id == 'all' && $request->status_id != 'all')
        {
            switch ($request->status_id) {
                case 1 :  $pieces->where('status','preparation')->get(); break;
                case 2 :  $pieces->where('status','fitup')->get(); break;
                case 3 :  $pieces->where('status','welding'); break;
                case 4 :  $pieces->where(function ($query) {$query->where('status', 'galvanization_send')->orWhere('status', 'galvanization_receive'); })->get() ;break;
                case 5 :  $pieces->where('status','paint')->get(); break;
                case 6 :  $pieces->where('status','packing')->get(); break;
                case 8 :  $pieces->where('status','shipping')->get(); break;
                case 10:  $pieces->where('status','delivery')->get(); break;
                case 'return':  $pieces->where('status','return')->get(); break;
                default: return back()->withErrors(['error_msg' => 'Invalid status ID']);
            }
        }elseif ($request->qc_engineer_id != 'all' && $request->status_id != 'all')
        {
            $pieces = $pieces->where('qc_by_id', $request->qc_engineer_id);
            switch ($request->status_id) {
                case 1: $pieces->where('status', 'preparation'); break;
                case 2: $pieces->where('status', 'fitup'); break;
                case 3: $pieces->where('status', 'welding'); break;
                case 4: $pieces->where(function ($query) {
                    $query->where('status', 'galvanization_send')
                        ->orWhere('status', 'galvanization_receive');
                }); break;
                case 5: $pieces->where('status', 'paint'); break;
                case 6: $pieces->where('status', 'packing'); break;
                case 8: $pieces->where('status', 'shipping'); break;
                case 10: $pieces->where('status', 'delivery'); break;
                case 'return': $pieces->where('status', 'return'); break;
                default: return back()->withErrors(['error_msg' => 'Invalid status ID']);
            }
        }
        $pieces = $pieces->get();

        $totalWeight =($pieces->sum('weight'));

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
                    $piece->mark_name,
                    $piece->name,
                    $piece->action_date,
                    $piece->status,
                    $piece->status_name_en,
                    $piece->barcode,
                    $piece->weight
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

        //        $prepPiece = Piece::with('mark','preparationUser','preparationArea')
//            ->whereBetween('preparation_date', [$start_date, $end_date])
//            ->get();
//
//        $fitUpPiece = Piece::with('mark','fitUpUser','fitUpArea')
//            ->whereBetween('fit_up_date', [$start_date, $end_date])
//            ->get();
//        $weldingPiece = Piece::with('mark','weldingUser','weldingArea')
//            ->whereBetween('welding_date', [$start_date, $end_date])
//            ->get();
//        $galvanizationSendPiece= Piece::with('mark','galvanizeSendUser')
//            ->whereBetween('galvanize_send_date', [$start_date, $end_date])
//            ->get();
//        $galvanizationReceivePiece= Piece::with('mark','galvanizeReceiveUser')
//            ->orWhereBetween('galvanize_receive_date', [$start_date, $end_date])
//            ->get();
//        $paintingPiece = Piece::with('mark','paintUser')
//            ->whereBetween('paint_date', [$start_date, $end_date])
//            ->get();
//
//        $packingPiece = Piece::with('mark','packingUser')
//            ->whereBetween('packing_date', [$start_date, $end_date])
//            ->get();
//
//        $storingInPiece = Piece::with('mark','storingInUser')
//            ->whereBetween('storing_in_date', [$start_date, $end_date])
//            ->get();
//        $storingOutPiece = Piece::with('mark','storingOutUser')
//            ->whereBetween('storing_out_date', [$start_date, $end_date])
//            ->get();
//        $shippingPiece = Piece::with('mark','shippingUser')
//            ->whereBetween('shipping_date', [$start_date, $end_date])
//            ->get();
//        $deliveryPiece = Piece::with('mark','deliveryUser')
//            ->whereBetween('delivery_date', [$start_date, $end_date])
//            ->get();
//        $returnPiece = Piece::with('mark','returnUser')
//            ->whereBetween('return_date', [$start_date, $end_date])
//            ->get();
        //
//        if ($request->foremen_id != 'all' && $request->status_id != 'all'){
//            switch ($request->status_id){
//                case 1 :
//                    $pieces->where('status','preparation')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 2 :
//                    $pieces->where('status','fitup')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 3 :
//                    $pieces->where('status','welding')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 4 :
//                    $galvanizationSendPiece = (clone $pieces)->where(function($query) use ($request) {
//                        $query->where('status','galvanization_send')->where('foremen_id', $request->foremen_id)->get();
//                    });
//                    $galvanizationReceivePiece =  (clone $pieces)->where(function($query) use ($request) {
//                        $query->where('status','galvanization_receive')->where('foremen_id', $request->foremen_id)->get();
//                    });
//                   $pieces = $galvanizationSendPiece->concat($galvanizationReceivePiece);
//                    break;
//                case 5 :
//                    $pieces->where('status','paint')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 6 :
//                    $pieces->where('status','packing')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 8 :
//                    $pieces->where('status','Shipping Receive')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 9 :
//                    $pieces->where('status','delivery')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//                case 'return' :
//                    $pieces->where('status','return')->where('foremen_id', $request->foremen_id)->get();
//                    break;
//            }
//        }
//        else if ($request->foremen_id != 'all' && $request->status_id == 'all'){
//            $pieces->where('foremen_id',$request->foremen_id)->get();
//          /*            $prepPiece          = $prepPiece->where('preparation_by', $request->foremen_id);
//            $fitUpPiece         = $fitUpPiece->where('fit_up_by', $request->foremen_id);
//            $weldingPiece       = $weldingPiece->where('welding_by', $request->foremen_id);
//            $galvanizationSendPiece = $galvanizationSendPiece->where(function($query) use ($request) {
//                $query->where('galvanize_send_by', $request->foremen_id);
//            });
//            $galvanizationReceivePiece = $galvanizationReceivePiece->where(function($query) use ($request) {
//                $query->where('galvanize_receive_by', $request->foremen_id);
//            });
//            $paintingPiece      = $paintingPiece->where('paint_by', $request->foremen_id);
//            $packingPiece       = $packingPiece->where('packing_by', $request->foremen_id);
////            $storingInPiece     = $storingInPiece->where('storing_in_by', $request->foremen_id);
////            $storingOutPiece    = $storingOutPiece->where('storing_out_by', $request->foremen_id);
//            $shippingPiece      = $shippingPiece->where('shipping_by', $request->foremen_id);
//            $deliveryPiece      = $deliveryPiece->where('delivery_by', $request->foremen_id);
//            $returnPiece        = $returnPiece->where('return_by', $request->foremen_id);
//
//            $pieces = $prepPiece->concat($fitUpPiece)
//                ->concat($weldingPiece)
//                ->concat($galvanizationSendPiece)
//                ->concat($galvanizationReceivePiece)
//                ->concat($paintingPiece)
//                ->concat($packingPiece)
//                ->concat($shippingPiece)
//                ->concat($deliveryPiece)
//                ->concat($returnPiece);*/
//        }
//        else if ($request->foremen_id == 'all' && $request->status_id != 'all'){
//            switch ($request->status_id){
//                case '1' :
//                    $pieces->where('status','preparation')->get();
//                    break;
//                case '2' :
//                   $pieces->where('status','fitup')->get();
//                    break;
//                case '3' :
//                   $pieces->where('status','welding')->get();
//                    break;
//                case '4' :
//                    $galvanizationSendPiece = (clone $pieces)->where(function($query) use ($request) {
//                        $query->where('status','galvanization_send')->get();
//                    });
//                    $galvanizationReceivePiece =  (clone $pieces)->where(function($query) use ($request) {
//                        $query->where('status','galvanization_receive');
//                    });
//                    $pieces = $galvanizationSendPiece->concat($galvanizationReceivePiece);
//                    break;
//                case '5' :
//                       $pieces->where('status','paint')->get();
//                    break;
//                case '6' :
//                    $pieces->where('status','packing')->get();
//                    break;
//                case '8' :
//                     $pieces->where('status','Shipping Receive')->get();
//                    break;
//                case '9' :
//                    $pieces->where('status','delivery')->get();
//                    break;
//                case 'return' :
//                   $pieces->where('status','return')->get();
//                    break;
//            }
//        }
//        else if ($request->foremen_id == 'all' && $request->status_id == 'all'){
//          /*  $pieces = $prepPiece->concat($fitUpPiece)
//                ->concat($weldingPiece)
//                ->concat($galvanizationSendPiece)
//                ->concat($galvanizationReceivePiece)
//                ->concat($paintingPiece)
//                ->concat($packingPiece)
//                ->concat($storingInPiece)
//                ->concat($storingOutPiece)
//                ->concat($shippingPiece)
//                ->concat($deliveryPiece)
//                ->concat($returnPiece);*/
//            $pieces;
//        }
//        $pieces =  $pieces->get();
//
////        $totalWeight = collect($pieces)->sum(function ($piece) {
////            return $piece['mark']['weight'];
////        });
//        $totalWeight = $pieces->sum('weight');

        $pieces = DB::table('foremen_logs')
            ->select('foremen_logs.item_type', 'foremen_logs.status', 'foremen_logs.created_at AS action_date', 'pieces.*',
                'piece_marks.name AS mark_name', 'piece_marks.weight', 'users.name')
            ->leftJoin('pieces', 'pieces.id', '=', 'foremen_logs.item_id')
            ->leftJoin('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
            ->leftJoin('users', 'users.id', '=', 'foremen_logs.foremen_id')
            ->where('foremen_logs.item_type','Piece')
            ->whereNull('foremen_logs.deleted_at')
            ->whereBetween('foremen_logs.created_at', [$start_date, $end_date]);

        if ($request->foremen_id != 'all' && $request->status_id != 'all') {
            $status = $request->status_id;
            $pieces = $pieces->where('foremen_id', $request->foremen_id);
            switch ($status) {
                case 1:
                    $pieces = $pieces->where('status', 'preparation');
                    break;
                case 2:
                    $pieces = $pieces->where('status', 'fitup');
                    break;
                case 3:
                    $pieces = $pieces->where('status', 'welding');
                    break;
                case 4:
                    $pieces = $pieces->whereIn('status', ['galvanization_send', 'galvanization_receive']);
                    break;
                case 5:
                    $pieces = $pieces->where('status', 'paint');
                    break;
                case 6:
                    $pieces = $pieces->where('status', 'packing');
                    break;
                case 8:
                    $pieces = $pieces->where('status', 'Shipping Receive');
                    break;
                case 9:
                    $pieces = $pieces->where('status', 'Delivery');
                    break;
                case 10:
                    $pieces = $pieces->where('status', 'Delivered');
                    break;
                case 'return':
                    $pieces = $pieces->where('status', 'return');
                    break;
            }
        } elseif ($request->foremen_id != 'all' && $request->status_id == 'all') {
            $pieces = $pieces->where('foremen_id', $request->foremen_id);
        } elseif ($request->foremen_id == 'all' && $request->status_id != 'all') {

            $status = $request->status_id;
            switch ($status) {
                case '1':
                    $pieces = $pieces->where('status', 'preparation');
                    break;
                case '2':
                    $pieces = $pieces->where('status', 'fitup');
                    break;
                case '3':
                    $pieces = $pieces->where('status', 'welding');
                    break;
                case '4':
                    $pieces = $pieces->whereIn('status', ['galvanization_send', 'galvanization_receive']);
                    break;
                case '5':
                    $pieces = $pieces->where('status', 'paint');
                    break;
                case '6':
                    $pieces = $pieces->where('status', 'packing');
                    break;
                case '8':
                    $pieces = $pieces->where('status', 'Shipping Receive');
                    break;
                case '9':
                    $pieces = $pieces->where('status', 'delivery');
                    break;
                case '10':
                    $pieces = $pieces->where('status', 'Delivered');
                    break;
                case 'return':
                    $pieces = $pieces->where('status', 'return');
                    break;
            }
        }

        $pieces = $pieces->get();

        $totalWeight = $pieces->sum('weight');
        $totalWeight = round($totalWeight, 3);

        return view('production::reports.foremen',compact('start_date','end_date','pieces','totalWeight'));
    }

//    public function piecesReport(Request $request ,$jobId=null)
//    {
//        if (!Auth::user()->hasPermission('Pieces Summary Reports', 'Read')) {
//            abort(403);
//        }
//        $colsArray = [DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count")];
//        $piecesQuery = DB::table('pieces')//, ,'left'
//        ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
//            ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
//            ->join('zones', 'zones.id', '=', 'buildings.zone_id')
//            ->join('jobs', 'jobs.id', '=', 'zones.job_id')
//            ->whereNull('pieces.deleted_at')
//            ->whereNull('piece_marks.deleted_at')
//            ->whereNull('buildings.deleted_at')
//            ->whereNull('zones.deleted_at')
//            ->whereNull('jobs.deleted_at');
//
//
//        $colsArray = $this->getArr($request, $piecesQuery, $colsArray);
//
//        $total_pieces_count =$piecesQuery->count();
//        $total_fitup_welding_pieces_count =(clone $piecesQuery)->where('is_fitup', true)->count();
//        $total_galv_pieces_count =(clone $piecesQuery)->where('is_galvanized', true)->count();
//        $total_paint_pieces_count =(clone $piecesQuery)->where('is_painted', true)->count();
//        $acceptedPieces = (clone $piecesQuery)
//            ->where(function ($q) {
//                $q->whereNull('preparation_qc_status_id')->orWhere('preparation_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('packing_qc_status_id')->orWhere('packing_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('storing_qc_status_id')->orWhere('storing_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
//            })
//            ->where(function ($q) {
//                $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
//            });
//        $statusPieces = (clone $acceptedPieces)
//            ->groupBy('status_id')
//            ->select(array_merge($colsArray, ['status_id']));
//
//        $qbuilder = DB::table('statuses')->joinSub($statusPieces, 'pieces_totals', function ($join) {
//            $join->on('statuses.id', '=', 'pieces_totals.status_id');
//        }, null, null, 'left')
//            ->select('statuses.name', DB::raw('coalesce(total_weight,0) As total_weight'), DB::raw("coalesce(pieces_count,0) as pieces_count"))
//            ->whereNotIn('name', ['Storing'])
//            ->orderBy('statuses.id', 'asc');
//
//        /**********         get total piece count and weight in rejected status    **********/
//        $rejectedQBuilder = (clone $piecesQuery)->where(function ($query) {
//            $query->where('preparation_qc_status_id', '=', 2)
//                ->orWhere('fit_up_qc_status_id', '=', 2)
//                ->orWhere('welding_qc_status_id', '=', 2)
//                ->orWhere('galvanize_send_qc_status_id', '=', 2)
//                ->orWhere('galvanize_receive_qc_status_id', '=', 2)
//                ->orWhere('paint_qc_status_id', '=', 2)
//                ->orWhere('packing_qc_status_id', '=', 2)
//                ->orWhere('storing_qc_status_id', '=', 2)
//                ->orWhere('delivery_qc_status_id', '=', 2)
//                ->orWhere('return_qc_status_id', '=', 2);
//        })
//            ->select($colsArray);
//        /**********         get total piece count and weight when piece need galvanization    **********/
//        $statuses_is_galv = (clone $statusPieces)->where('is_galvanized', 1)/*->orWhere('is_preGalvanized', 1)*/->get();
//
//        $preparationQB = (clone $acceptedPieces)->where('status_id', '>', 1)->select($colsArray);
//        $preparationQCQB = (clone $acceptedPieces)->where('status_id', 1)->whereNotNull('preparation_date')->whereNull('preparation_qc_date')->select($colsArray);
//        $fitupQB = (clone $acceptedPieces)->where('is_fitup', 1)->where('status_id', '>', 2)->select($colsArray);
//        $fitupQCQB = (clone $acceptedPieces)->where('status_id', 2)->whereNotNull('fit_up_date')->whereNull('fit_up_qc_date')->select($colsArray);
//
//        $weldingQB = (clone $acceptedPieces)->where('is_fitup', 1)->where('status_id', '>', 3)->select($colsArray);
//        $weldingQCQB = (clone $acceptedPieces)->where('status_id', 3)->whereNotNull('welding_date')->whereNull('welding_qc_date')->select($colsArray);
//
//        $galvanizedQB = (clone $acceptedPieces)->where('is_galvanized', 1)/*->orWhere('is_preGalvanized', 1)*/->where('status_id', '>', 4)->select($colsArray);
//        $galvanizedSendQCQB = (clone $acceptedPieces)->where('is_galvanized', 1)->where('status_id', 4)
//            ->whereNotNull('galvanize_send_date')->whereNull('galvanize_send_qc_date')->select($colsArray);
//        $galvanizedReceiveQCQB = (clone $acceptedPieces)->where('is_galvanized', 1)->where('status_id', 4)
//            ->whereNotNull('galvanize_send_qc_date')->whereNotNull('galvanize_receive_date')
//            ->whereNull('galvanize_receive_qc_date')->select($colsArray);
//
//        $paintQB = (clone $acceptedPieces)->where('is_painted', 1)->where('status_id', '>', 5)->select($colsArray);
//        $paintQCQB = (clone $acceptedPieces)->where('is_painted', 1)->where('status_id', 5)
//            ->whereNotNull('paint_date')->whereNull('paint_qc_date')->select($colsArray);
//
//        $packingQB = (clone $acceptedPieces)->where('status_id', '>', 6)->select($colsArray);
//
//        $shippingQB = (clone $acceptedPieces)->where('status_id', '>', 8)->select($colsArray);
//
//        $deliveryQB = (clone $acceptedPieces)->where('status_id', 10)->select($colsArray);
//        $deliveryQCQB = (clone $acceptedPieces)->where('status_id', 9)->whereNotNull('delivery_date')->whereNull('delivery_qc_date')->select($colsArray);
//
//        $statuses = $qbuilder->get();
//        $statuses_rejected = $rejectedQBuilder->get();
//        $rejectedTotalWeight = $statuses_rejected->sum('total_weight');
//        $total_piece = $statuses->sum('pieces_count');
//        $galvanized_pieces_count = $statuses_is_galv->sum('pieces_count');
//        $total_pro_pieces_weight =$piecesQuery->sum('weight');
//
//       $pieces_report_array = [ 'preparationWeight' => $preparationQB->get()->sum('total_weight'),
//           'fitUpWeight' => $fitupQB->get()->sum('total_weight'),
//           'weldingWeight' => $weldingQB->get()->sum('total_weight'),
//           'galvanizedWeight' => $galvanizedQB->get()->sum('total_weight'),
//           'paintWeight' => $paintQB->get()->sum('total_weight'),
//           'packingWeight' => $packingQB->get()->sum('total_weight'),
//           'shippingWeight' => $shippingQB->get()->sum('total_weight'),
//           'deliveryWeight' => $deliveryQB->get()->sum('total_weight'),
//           'rejectedWeight' => $rejectedTotalWeight,
//           'rejectedTotalWeight' => $rejectedTotalWeight,
//           'Preparation' => ($preparationQB->count() * 100) / $total_piece,
//           'preparationQB' => $preparationQB->count(),
//           'preparationQCQB' => $preparationQCQB->count(),
//           'fitupQB' => $fitupQB->count(),
//           'fitupQCQB' => $fitupQCQB->count(),
//           'weldingQB' => $weldingQB->count(),
//           'weldingQCQB' => $weldingQCQB->count(),
//           'galvanizedQB' => $galvanizedQB->count(),
//           'galvanizedSendQCQB' => $galvanizedSendQCQB->count(),
//           'galvanizedReceiveQCQB' => $galvanizedReceiveQCQB->count(),
//           'paintQB' => $paintQB->count(),
//           'paintQCQB' => $paintQCQB->count(),
//           'packingQB' => $packingQB->count(),
//           'shippingQB' => $shippingQB->count(),
//           'deliveryQB' => $deliveryQB->count(),
//           'deliveryQCQB' => $deliveryQCQB->count(),
//       ];
//
//        return view('production::reports.summaryPieces',compact('statuses','total_pieces_count','total_fitup_welding_pieces_count','total_galv_pieces_count','total_paint_pieces_count','total_pro_pieces_weight','pieces_report_array'));
//    }

    public function piecesSummaryDetailsReport(Request $request , $jobId=null )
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
            ->join('profile_names', 'piece_marks.profile_name_id', '=', 'profile_names.id')
            ->join('profile_sizes', 'piece_marks.profile_size_id', '=', 'profile_sizes.id')
            ->join('lengths', 'piece_marks.length_id', '=', 'lengths.id')
            ->whereNull('pieces.deleted_at')
            ->whereNull('piece_marks.deleted_at')
            ->whereNull('buildings.deleted_at')
            ->whereNull('zones.deleted_at')
            ->whereNull('jobs.deleted_at')->select('piece_marks.*',
            'profile_names.name AS profile_name', 'profile_sizes.name AS profile_size', 'lengths.value AS length_value',
            DB::raw('COUNT(pieces.id) AS pieces_count'),
            DB::raw('SUM(piece_marks.weight) AS total_weight'),

            DB::raw('CASE WHEN pieces.preparation_qc_date  IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_prep_count'),
            DB::raw('CASE WHEN pieces.preparation_qc_date  IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_prep_weight'),

            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_fitup = 1 THEN piece_marks.weight END) END AS total_need_fitup_weight'),

            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_fitup = 1 AND pieces.fit_up_qc_date IS NOT NULL THEN pieces.id END) END AS complete_fitup_count'),
            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_fitup = 1 AND pieces.fit_up_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_fitup_weight'),

            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_fitup = 1 AND pieces.welding_qc_date IS NOT NULL THEN pieces.id END) END AS complete_welding_count'),
            DB::raw('CASE WHEN piece_marks.is_fitup = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_fitup = 1 AND pieces.welding_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_welding_weight'),

            DB::raw('CASE WHEN piece_marks.is_galvanized = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_galvanized = 1
             THEN piece_marks.weight END) END AS complete_need_galvanization_weight'),

            DB::raw('CASE WHEN piece_marks.is_galvanized = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_galvanized = 1
            AND pieces.galvanize_send_qc_date IS NOT NULL AND pieces.galvanize_receive_qc_date IS NOT NULL THEN pieces.id END) END AS complete_galvanization_count'),
            DB::raw('CASE WHEN piece_marks.is_galvanized = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_galvanized = 1
            AND pieces.galvanize_send_qc_date IS NOT NULL AND pieces.galvanize_receive_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_galvanization_weight'),

            DB::raw('CASE WHEN piece_marks.is_painted = 0 THEN "" ELSE COUNT(CASE WHEN piece_marks.is_painted = 1 AND pieces.paint_qc_date IS NOT NULL THEN pieces.id END) END AS complete_paint_count'),
            DB::raw('CASE WHEN piece_marks.is_painted = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_painted = 1 AND pieces.paint_qc_date IS NOT NULL THEN piece_marks.weight END) END AS complete_paint_weight'),
            DB::raw('CASE WHEN piece_marks.is_painted = 0 THEN "" ELSE SUM(CASE WHEN piece_marks.is_painted = 1  THEN piece_marks.weight END) END AS total_need_paint_weight'),

            DB::raw('CASE WHEN pieces.packing_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_packing_count'),
            DB::raw('CASE WHEN pieces.packing_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_packing_weight'),

            DB::raw('CASE WHEN pieces.shipping_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_shipping_count'),
            DB::raw('CASE WHEN pieces.shipping_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_shipping_weight'),

            DB::raw('CASE WHEN pieces.delivery_qc_date IS NOT NULL THEN COUNT(pieces.id) ELSE "0" END AS complete_delivery_count'),
            DB::raw('CASE WHEN pieces.delivery_qc_date IS NOT NULL THEN SUM(piece_marks.weight) ELSE "0" END AS complete_delivery_weight')
        )/* ->groupBy('piece_marks.id')*/;


        $colsArray = $this->getArr($request, $piecesQuery, $colsArray);

        $piecesGroupByMarkQuery = (clone $piecesQuery)->groupBy('piece_marks.id')->get();

        $total_pieces_count =(clone$piecesQuery)->count();
        $total_fitup_welding_pieces_weight =(clone $piecesQuery)->where('is_fitup', true)->get()->sum('total_weight');
        $total_galv_pieces_weight =(clone $piecesQuery)->where('is_galvanized', true)->get()->sum('total_weight');
        $total_paint_pieces_weight =(clone $piecesQuery)->where('is_painted', true)->get()->sum('total_weight');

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
        $total_pro_pieces_weight =(clone $piecesQuery)->sum('weight');

        $prepWeight = $preparationQB->get()->sum('total_weight');
        $fitUpWeight = $fitupQB->get()->sum('total_weight');
        $weldingWeight = $weldingQB->get()->sum('total_weight');
        $paintWeight = $paintQB->get()->sum('total_weight');
        $deliveryWeight = $deliveryQB->get()->sum('total_weight');


        $buildingName = '';
        $release_date = '';
        $projectName =Job::where('id', $request->job_id)->with('contract.customer')->first();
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
            $header = [
                    [
                        'AL SHAHIN CO.',
                        'FOR METAL ',
                        'INDUSTRIES LTD.',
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
                'BAL',
                'Welding',
                'BAL',
                'Painting',
                'BAL',
                'Delivery',
                'BAL',
            ];
            $table_data = [];

        foreach ($piecesGroupByMarkQuery as $mark) {

            $table_data[] = [
                $mark->name,
                $mark->pieces_count,
                $mark->profile_name,
                $mark->profile_size,
                $mark->length_value,
                $mark->area,
                $mark->total_weight,
                $mark->complete_fitup_weight,
               abs(floatval($mark->total_need_fitup_weight) - floatval($mark->complete_fitup_weight)),
                $mark->complete_welding_weight,
                abs(floatval($mark->total_need_fitup_weight) - floatval($mark->complete_welding_weight)),
                $mark->complete_paint_weight,
                abs(floatval($mark->total_need_paint_weight) - floatval($mark->complete_paint_weight)),
                $mark->complete_delivery_weight,
                $mark->total_weight - $mark->complete_delivery_weight,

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
            abs(floatval($mark->total_need_fitup_weight) - floatval($fitUpWeight)),
            $weldingWeight,
            abs(floatval($mark->total_need_fitup_weight) - floatval($weldingWeight)),
            $paintWeight,
            abs(floatval($mark->total_need_paint_weight) - floatval($paintWeight)),
            $deliveryWeight,
            abs(floatval($total_pro_pieces_weight) - floatval($deliveryWeight)),

        ];
        $exported_data = collect()
            ->push($header)
            ->push($table_headings)
            ->push($table_data)
            ->push($calTotal);

        $exported_data = array_merge($header, [$table_headings], $table_data, [$calTotal]);
        return (Collection::make($exported_data))->downloadExcel('markReport.xlsx');
        }

        return view('production::reports.summaryDetails',compact('piecesGroupByMarkQuery',
            'total_pro_pieces_weight','total_pieces_count',
                       'prepWeight','fitUpWeight','weldingWeight',
                        'paintWeight','deliveryWeight',
                       'release_date','buildingName','projectName',
                      'total_fitup_welding_pieces_weight','total_galv_pieces_weight','total_paint_pieces_weight'));


    }

    public function technicalReport(Request $request,$jobId=null){
        if (!Auth::user()->hasPermission('Technical Reports', 'Read')) {
            abort(403);
        }
        $start_date = Carbon::parse($request->start_date);
        $end_date = Carbon::parse($request->end_date)->endOfDay();

//        $marksQuery = PieceMark::query()
//            ->select(
//                'piece_marks.*',
//                'contract.Name AS job_name',
//                'zones.name AS zone_name',
//                'buildings.name AS building_name',
//                DB::raw('COUNT(pieces.id) AS piece_count'),
//                DB::raw('SUM(piece_marks.weight) AS total_weight')
//            )
//            ->leftJoin('buildings', 'buildings.id', '=', 'piece_marks.building_id')
//            ->leftJoin('zones', 'zones.id', '=', 'buildings.zone_id')
//            ->leftJoin('jobs', 'jobs.id', '=', 'zones.job_id')
//            ->leftJoin('contract', 'contract.ContractID', '=', 'jobs.project_id')
//            ->leftJoin('pieces', 'pieces.mark_id', '=', 'piece_marks.id')
//            ->whereNull('piece_marks.deleted_at')
//            ->whereBetween('piece_marks.created_at', [$start_date, $end_date])
//            ->groupBy('piece_marks.id')
//            ->orderBy('piece_marks.id');

//        if ($request->mark_id) {
//            $marksQuery->where('piece_marks.mark_id', $request->mark_id);
//        } elseif ($request->building_id) {
//            $marksQuery->where('piece_marks.building_id', $request->building_id);
//        } elseif ($request->zone_id) {
//            $marksQuery->where('zones.id', $request->zone_id);
//        } elseif ($request->job_id) {
//            $marksQuery->where('jobs.id', $request->job_id);
//        }

        $marksQuery = PieceMark::select(
                'contract.Name AS job_name','jobs.created_at',
                DB::raw('SUM(piece_marks.weight) AS total_weight'),
                DB::raw('COUNT(pieces.id) AS piece_count')
            )
            ->leftJoin('buildings', 'buildings.id', '=', 'piece_marks.building_id')
            ->leftJoin('zones', 'zones.id', '=', 'buildings.zone_id')
            ->leftJoin('jobs', 'jobs.id', '=', 'zones.job_id')
            ->leftJoin('contract', 'contract.ContractID', '=', 'jobs.project_id')
            ->leftJoin('pieces', 'pieces.mark_id', '=', 'piece_marks.id')
            ->whereNull('piece_marks.deleted_at')
            ->whereBetween('piece_marks.created_at', [$start_date, $end_date])
            ->groupBy('jobs.id')
            ->orderBy('jobs.id');

        $marks = $marksQuery->get();

        $totalWeight = $marks->sum('total_weight');
        $total_pieces_count = $marks->sum('piece_count');

        return view('production::reports.technical',compact('start_date','end_date','marks','totalWeight','total_pieces_count'));
    }

    public function technicalAllJobsReport(Request $request,$jobId=null){
        if (!Auth::user()->hasPermission('Technical Reports', 'Read')) {
            abort(403);
        }
        $start_date = Carbon::parse($request->start_date);
        $end_date = Carbon::parse($request->end_date)->endOfDay();

        $marksQuery = PieceMark::select(
            'contract.Name AS job_name',                        // Project name (contract)
            DB::raw('SUM(piece_marks.weight) AS total_weight'),      // Total weight of piece_marks across all jobs in the project
            DB::raw('COUNT(pieces.id) AS piece_count'),              // Total count of pieces for all jobs in the project
            DB::raw('COUNT(DISTINCT jobs.id) AS job_count')          // Number of distinct jobs in each project
        )
            ->leftJoin('buildings', 'buildings.id', '=', 'piece_marks.building_id')
            ->leftJoin('zones', 'zones.id', '=', 'buildings.zone_id')
            ->leftJoin('jobs', 'jobs.id', '=', 'zones.job_id')
            ->leftJoin('contract', 'contract.ContractID', '=', 'jobs.project_id')
            ->leftJoin('pieces', 'pieces.mark_id', '=', 'piece_marks.id')
            ->whereNull('piece_marks.deleted_at')
            ->whereNull('pieces.deleted_at')
            ->groupBy('contract.ContractID')                             // Group by project
            ->orderBy('contract.ContractID');
        $marks = $marksQuery->get();

        $totalWeight = $marks->sum('total_weight');
        $total_pieces_count = $marks->sum('piece_count');

        return view('production::reports.technical',compact('start_date','end_date','marks','totalWeight','total_pieces_count'));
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


    // *********************         New Version Of Pieces Report       *********************//

    /**
     * Pieces Report Function
     */
    /* public function piecesReport(Request $request, $jobId = null)
     {
         // Authorization check
         if (!Auth::user()->hasPermission('Pieces Summary Reports', 'Read')) {
             abort(403);
         }

         // Base query for pieces
         $piecesQuery = DB::table('pieces')
             ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
             ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
             ->join('zones', 'zones.id', '=', 'buildings.zone_id')
             ->join('jobs', 'jobs.id', '=', 'zones.job_id')
             ->whereNull('pieces.deleted_at')
             ->whereNull('piece_marks.deleted_at')
             ->whereNull('buildings.deleted_at')
             ->whereNull('zones.deleted_at')
             ->whereNull('jobs.deleted_at');

         // Add additional filters from request
         $colsArray = $this->getArr($request, $piecesQuery, [
             DB::raw('SUM(piece_marks.weight) AS total_weight'),
             DB::raw('COUNT(pieces.id) AS pieces_count')
         ]);

         // Summarize counts
         $totalPiecesCount = $piecesQuery->count();
         $fitupPiecesCount = $this->countPiecesByCondition($piecesQuery, 'is_fitup', true);
         $galvanizedPiecesCount = $this->countPiecesByCondition($piecesQuery, 'is_galvanized', true);
         $paintedPiecesCount = $this->countPiecesByCondition($piecesQuery, 'is_painted', true);

         // Filter accepted pieces
         $acceptedPiecesQuery = $this->filterAcceptedPieces(clone $piecesQuery);

         // Status-wise grouping
         $statusPieces = (clone $acceptedPiecesQuery)
             ->groupBy('status_id')
             ->select(array_merge($colsArray, ['status_id']));

         // Fetch status data
         $statuses = DB::table('statuses')
             ->joinSub($statusPieces, 'pieces_totals', function ($join) {
                 $join->on('statuses.id', '=', 'pieces_totals.status_id');
             }, null, null, 'left')
             ->select('statuses.name', DB::raw('COALESCE(total_weight, 0) AS total_weight'), DB::raw('COALESCE(pieces_count, 0) AS pieces_count'))
             ->whereNotIn('name', ['Storing'])
             ->orderBy('statuses.id', 'asc')
             ->get();

         // Rejected pieces calculation
         $rejectedPiecesQuery = $this->filterRejectedPieces(clone $piecesQuery);
         $rejectedStatuses = $rejectedPiecesQuery->get();
         $rejectedTotalWeight = $rejectedStatuses->sum('total_weight');

         // Stage-wise calculations
         $stageData = $this->calculateStageData($acceptedPiecesQuery, $colsArray);

         // Total weight
         $totalWeight = $piecesQuery->sum('weight');

         // Prepare report data
         $reportData = array_merge($stageData, [
             'totalPiecesCount' => $totalPiecesCount,
             'fitupPiecesCount' => $fitupPiecesCount,
             'galvanizedPiecesCount' => $galvanizedPiecesCount,
             'paintedPiecesCount' => $paintedPiecesCount,
             'rejectedTotalWeight' => $rejectedTotalWeight,
             'totalWeight' => $totalWeight,
         ]);

         // Return view with data
         return view('production::reports.summaryPieces', compact('statuses', 'reportData'));
     }*/

    /**
     * Helper function to count pieces by a specific condition.
     */
    /*private function countPiecesByCondition($query, $field, $value)
    {
        return (clone $query)->where($field, $value)->count();
    }*/

    /**
     * Helper function to filter accepted pieces.
     */
    /* private function filterAcceptedPieces($query)
     {
         return $query->where(function ($q) {
             $statuses = [
                 'preparation_qc_status_id', 'fit_up_qc_status_id', 'welding_qc_status_id',
                 'galvanize_send_qc_status_id', 'galvanize_receive_qc_status_id', 'paint_qc_status_id',
                 'packing_qc_status_id', 'storing_qc_status_id', 'delivery_qc_status_id', 'return_qc_status_id'
             ];

             foreach ($statuses as $status) {
                 $q->whereNull($status)->orWhere($status, '!=', 2);
             }
         });
     }*/

    /**
     * Helper function to filter rejected pieces.
     */
    /*  private function filterRejectedPieces($query)
      {
          return $query->where(function ($q) {
              $statuses = [
                  'preparation_qc_status_id', 'fit_up_qc_status_id', 'welding_qc_status_id',
                  'galvanize_send_qc_status_id', 'galvanize_receive_qc_status_id', 'paint_qc_status_id',
                  'packing_qc_status_id', 'storing_qc_status_id', 'delivery_qc_status_id', 'return_qc_status_id'
              ];

              foreach ($statuses as $status) {
                  $q->orWhere($status, '=', 2);
              }
          });
      }*/

    /**
     * Helper function to calculate stage data.
     */
    /* private function calculateStageData($query, $colsArray)
     {
         $stages = [
             'preparation' => ['status_id', '>', 1],
             'fitUp' => ['is_fitup', '=', 1, 'status_id', '>', 2],
             'welding' => ['is_fitup', '=', 1, 'status_id', '>', 3],
             'galvanized' => ['is_galvanized', '=', 1, 'status_id', '>', 4],
             'paint' => ['is_painted', '=', 1, 'status_id', '>', 5],
             'packing' => ['status_id', '>', 6],
             'shipping' => ['status_id', '>', 8],
             'delivery' => ['status_id', '=', 10]
         ];

         $stageData = [];

         foreach ($stages as $stage => $conditions) {
             $stageQuery = clone $query;

             foreach (array_chunk($conditions, 2) as [$field, $operator, $value]) {
                 $stageQuery->where($field, $operator, $value);
             }

             $stageData["{$stage}Weight"] = $stageQuery->sum('total_weight');
         }

         return $stageData;
     }*/

    // *********************       End New Version Of Pieces Report       *********************//


    // *********************      Start calculate actual time for every status group by job     *********************//

    /**
     * Calculate the actual time each status takes for every project.
     */
    /*public function calculateStatusDurations(Request $request, $jobId = null)
    {
        // Authorization check
        if (!Auth::user()->hasPermission('Pieces Summary Reports', 'Read')) {
            abort(403);
        }

        $piecesQuery = DB::table('pieces')
            ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
            ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
            ->join('zones', 'zones.id', '=', 'buildings.zone_id')
            ->join('jobs', 'jobs.id', '=', 'zones.job_id')
            ->join('contract', 'contract.ContractID', '=', 'jobs.project_id')
            ->select(
                'jobs.id as job_id',
                'contract.Name as job_name',
                // Durations with the additional QC status condition
                DB::raw('SUM(IF(preparation_qc_status_id = 1, TIMESTAMPDIFF(SECOND, preparation_date, preparation_qc_date), 0)) as preparation_duration'),
                DB::raw('SUM(IF(fit_up_qc_status_id = 1 AND piece_marks.is_fitup, TIMESTAMPDIFF(SECOND, preparation_qc_date, fit_up_qc_date), 0)) as fit_up_duration'),
                DB::raw('SUM(IF(welding_qc_status_id = 1 AND piece_marks.is_fitup, TIMESTAMPDIFF(SECOND, fit_up_qc_date, welding_qc_date), 0)) as welding_duration'),
                DB::raw('SUM(IF(galvanize_receive_qc_status_id = 1 AND piece_marks.is_galvanized, TIMESTAMPDIFF(SECOND, IF(piece_marks.is_fitup, welding_qc_date, preparation_qc_date), galvanize_receive_qc_date), 0)) as galvanization_duration'),
                DB::raw('SUM(IF(paint_qc_status_id = 1 AND piece_marks.is_painted, TIMESTAMPDIFF(SECOND, IF(piece_marks.is_galvanized, galvanize_receive_qc_date, IF(piece_marks.is_fitup, welding_qc_date, preparation_qc_date)), paint_qc_date), 0)) as paint_duration'),
                DB::raw('SUM(IF(piece_marks.is_painted, TIMESTAMPDIFF(SECOND, paint_qc_date, packing_date), 0)) as packing_duration'),
                DB::raw('SUM(TIMESTAMPDIFF(SECOND, packing_date, shipping_date)) as shipping_duration'),
                DB::raw('SUM(IF(delivery_qc_status_id = 1, TIMESTAMPDIFF(SECOND, shipping_date, delivery_qc_date), 0)) as delivery_duration'),

                // Weight calculations with the additional QC status condition
                DB::raw('SUM(IF(preparation_qc_status_id = 1, piece_marks.weight, 0)) as preparation_weight'),
                DB::raw('SUM(IF(fit_up_qc_status_id = 1 AND piece_marks.is_fitup, piece_marks.weight, 0)) as fit_up_weight'),
                DB::raw('SUM(IF(welding_qc_status_id = 1 AND piece_marks.is_fitup, piece_marks.weight, 0)) as welding_weight'),
                DB::raw('SUM(IF(galvanize_receive_qc_status_id = 1 AND piece_marks.is_galvanized, piece_marks.weight, 0)) as galvanization_weight'),
                DB::raw('SUM(IF(paint_qc_status_id = 1 AND piece_marks.is_painted, piece_marks.weight, 0)) as paint_weight'),
                DB::raw('SUM(IF(packing_date IS NOT NULL, piece_marks.weight, 0)) as packing_weight'),
                DB::raw('SUM(IF(shipping_date IS NOT NULL, piece_marks.weight, 0)) as shipping_weight'),
                DB::raw('SUM(IF(delivery_qc_status_id = 1, piece_marks.weight, 0)) as delivery_weight')
            )
            ->whereNull('pieces.deleted_at')
            ->whereNull('piece_marks.deleted_at')
            ->whereNull('buildings.deleted_at')
            ->whereNull('zones.deleted_at')
            ->whereNull('jobs.deleted_at')
            ->groupBy('jobs.id');


        if ($jobId) {
            $piecesQuery->where('jobs.id', $jobId);
        }

        $statusDurations = $piecesQuery->get();

        $formattedData = [];

        foreach ($statusDurations as $data) {
            $formattedData[$data->job_id] = [
                'job_name' => $data->job_name,
                'preparation_duration' => $this->formatDuration($data->preparation_duration),
                'preparation_weight' => $data->preparation_weight,
                'fit_up_duration' => $this->formatDuration($data->fit_up_duration),
                'fit_up_weight' => $data->fit_up_weight,
                'welding_duration' => $this->formatDuration($data->welding_duration),
                'welding_weight' => $data->welding_weight,
                'galvanization_duration' => $this->formatDuration($data->galvanization_duration),
                'galvanization_weight' => $data->galvanization_weight,
                'paint_duration' => $this->formatDuration($data->paint_duration),
                'paint_weight' => $data->paint_weight,
                'packing_duration' => $this->formatDuration($data->packing_duration),
                'packing_weight' => $data->packing_weight,
                'shipping_duration' => $this->formatDuration($data->shipping_duration),
                'shipping_weight' => $data->shipping_weight,
                'delivery_duration' => $this->formatDuration($data->delivery_duration),
                'delivery_weight' => $data->delivery_weight,
            ];
        }

        return view('production::reports.status_durations', ['statusDurations' => $formattedData]);

        return response()->json($formattedData);
    }*/


    /**
     * Calculate QC duration (finished or ongoing).
     * almost same calculateStatusDurations but calculate based on current time (Note Not working correct need to review and update )
     */
    /*public function calculateQCDuration(Request $request, $jobId = null)
        {
            $piecesQuery = DB::table('pieces')
                ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
                ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
                ->join('zones', 'zones.id', '=', 'buildings.zone_id')
                ->join('jobs', 'jobs.id', '=', 'zones.job_id')
                ->select(
                    'jobs.id as job_id',
                    DB::raw('SUM(IF(preparation_qc_status_id = 1, TIMESTAMPDIFF(SECOND, preparation_date, COALESCE(preparation_qc_date, NOW())), 0)) as preparation_qc_duration'),
                    DB::raw('SUM(IF(fit_up_qc_status_id = 1 AND piece_marks.is_fitup, TIMESTAMPDIFF(SECOND, preparation_qc_date, COALESCE(fit_up_qc_date, NOW())), 0)) as fit_up_qc_duration'),
                    DB::raw('SUM(IF(welding_qc_status_id = 1 AND piece_marks.is_fitup, TIMESTAMPDIFF(SECOND, fit_up_qc_date, COALESCE(welding_qc_date, NOW())), 0)) as welding_qc_duration'),
                    DB::raw('SUM(IF(galvanize_receive_qc_status_id = 1 AND piece_marks.is_galvanized, TIMESTAMPDIFF(SECOND, COALESCE(welding_qc_date, preparation_qc_date), COALESCE(galvanize_receive_qc_date, NOW())), 0)) as galvanization_qc_duration'),
                    DB::raw('SUM(IF(paint_qc_status_id = 1 AND piece_marks.is_painted, TIMESTAMPDIFF(SECOND, COALESCE(galvanize_receive_qc_date, welding_qc_date, preparation_qc_date), COALESCE(paint_qc_date, NOW())), 0)) as paint_qc_duration'),
                    DB::raw('SUM(TIMESTAMPDIFF(SECOND, COALESCE(paint_qc_date, NOW()), COALESCE(packing_date, NOW()))) as packing_qc_duration'),
                    DB::raw('SUM(TIMESTAMPDIFF(SECOND, COALESCE(packing_date, NOW()), COALESCE(shipping_date, NOW()))) as shipping_qc_duration'),
                    DB::raw('SUM(IF(delivery_qc_status_id = 1, TIMESTAMPDIFF(SECOND, shipping_date, COALESCE(delivery_qc_date, NOW())), 0)) as delivery_qc_duration')
                )
                ->whereNull('pieces.deleted_at')
                ->whereNull('piece_marks.deleted_at')
                ->whereNull('buildings.deleted_at')
                ->whereNull('zones.deleted_at')
                ->whereNull('jobs.deleted_at')
                ->groupBy('jobs.id');

            if ($jobId) {
                $piecesQuery->where('jobs.id', $jobId);
            }

            $qcDurations = $piecesQuery->get();

            $formattedData = [];

            foreach ($qcDurations as $data) {
                $formattedData[$data->job_id] = [
                    'preparation_qc_duration' => $this->formatDuration($data->preparation_qc_duration),
                    'fit_up_qc_duration' => $this->formatDuration($data->fit_up_qc_duration),
                    'welding_qc_duration' => $this->formatDuration($data->welding_qc_duration),
                    'galvanization_qc_duration' => $this->formatDuration($data->galvanization_qc_duration),
                    'paint_qc_duration' => $this->formatDuration($data->paint_qc_duration),
                    'packing_qc_duration' => $this->formatDuration($data->packing_qc_duration),
                    'shipping_qc_duration' => $this->formatDuration($data->shipping_qc_duration),
                    'delivery_qc_duration' => $this->formatDuration($data->delivery_qc_duration),
                ];
            }

            return response()->json($formattedData);
        }*/


    /**
     * Format a duration in seconds to months, days, hours, minutes, and seconds.
     *
     * @param int $seconds
     * @return string
     */
    /*private function formatDuration($seconds)
    {
        if ($seconds <= 0 || $seconds === null) {
            return '0 M, 0 D, 00:00:00';
        }

        $interval = \Carbon\CarbonInterval::seconds($seconds)->cascade();

        return sprintf(
            ' %d M, %d D, %02d:%02d:%02d',
            $interval->months,
            $interval->days,
            $interval->hours,
            $interval->minutes,
            $interval->seconds
        );
    }*/


    // *********************      End calculate actual time for every status group by job     *********************//


}
