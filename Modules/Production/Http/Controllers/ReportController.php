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
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\QcLog;
use Modules\Production\Entities\Status;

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
        $statuses = Status::whereNotIn('name', ['storing'])->get();
        return view('production::reports.index', compact('pageTitle','qc_engineers','users','statuses','foremans'));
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

        if ($request->foremen_id != 'all' )
        {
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
            $storingInPiece     = $storingInPiece->where('storing_in_by', $request->foremen_id);
            $storingOutPiece    = $storingOutPiece->where('storing_out_by', $request->foremen_id);
            $shippingPiece      = $shippingPiece->where('shipping_by', $request->foremen_id);
            $deliveryPiece      = $deliveryPiece->where('delivery_by', $request->foremen_id);
            $returnPiece        = $returnPiece->where('return_by', $request->foremen_id);
        }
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

        $totalWeight = collect($pieces)->sum(function ($piece) {
            return $piece['mark']['weight'];
        });

        return view('production::reports.foremen',compact('start_date','end_date','pieces','totalWeight'));
    }


    public function create()
    {
        return view('production::create');
    }


    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        return view('production::show');
    }


    public function edit($id)
    {
        return view('production::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
