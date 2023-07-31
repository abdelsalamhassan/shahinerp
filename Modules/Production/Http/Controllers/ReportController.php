<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Management\Entities\User;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Status;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $pageTitle = 'Reports';
        $qc_engineers = User::whereHas('groups',function ($q){
            $q->where('group_name' , 'QC Manager')->orWhere('group_name','QC Engineer');
        })->get();
        $users = User::where('is_active',1)->get();
        $statuses = Status::all();
        return view('production::reports.index', compact('pageTitle','qc_engineers','users','statuses'));
    }

    public function QcReport(Request $request)
    {
        $start_date = Carbon::parse($request->start_date);
        $end_date = Carbon::parse($request->end_date)->endOfDay();

        //        $startTime = microtime(true);
//        $date_array = [
//            'preparation_qc_date',
//            'fit_up_qc_date',
//            'welding_qc_date',
//            'galvanize_send_qc_date',
//            'galvanize_receive_qc_date',
//            'paint_qc_date',
//            'paint_qc_date',
//            'packing_qc_date',
//            'storing_qc_date',
//            'delivery_qc_date',
//            'return_qc_date'
//        ];

        $prepPiece = Piece::with('mark','preparationQcInspector')
            ->whereBetween('preparation_qc_date', [$start_date, $end_date])
            ->get();
        $fitUpPiece = Piece::with('mark','fitUpQcInspector')
            ->whereBetween('fit_up_qc_date', [$start_date, $end_date])
            ->get();

        $weldingPiece = Piece::with('mark','weldingQcInspector')
            ->whereBetween('welding_qc_date', [$start_date, $end_date])
            ->get();
        $galvanizationPiece= Piece::with('mark','galvanizeSendQcInspector','galvanizeReceiveQcInspector')
            ->whereBetween('galvanize_send_qc_date', [$start_date, $end_date])
            ->orWhereBetween('galvanize_receive_qc_date', [$start_date, $end_date])
            ->get();
        $paintingPiece = Piece::with('mark','paintQcInspector')
            ->whereBetween('paint_qc_date', [$start_date, $end_date])
            ->get();

        $packingPiece = Piece::with('mark','packingQcInspector')
            ->whereBetween('packing_qc_date', [$start_date, $end_date])
            ->get();

        $storingPiece = Piece::with('mark','storingQcInspector')
            ->whereBetween('storing_qc_date', [$start_date, $end_date])
            ->get();
        $deliverygPiece = Piece::with('mark','deliveryQcInspector')
            ->whereBetween('delivery_qc_date', [$start_date, $end_date])
            ->get();
        $returnPiece = Piece::with('mark','returnQcInspector')
            ->whereBetween('return_qc_date', [$start_date, $end_date])
            ->get();


//        $endTime = microtime(true);
//        $executionTime = $endTime - $startTime;
//        dd("Query took " . $executionTime . " seconds to execute.");

        if ($request->qc_engineer_id != 'all' )
        {
            $prepPiece          = $prepPiece->where('preparation_qc_by', $request->qc_engineer_id);
            $fitUpPiece         = $fitUpPiece->where('fit_up_qc_by', $request->qc_engineer_id);
            $weldingPiece       = $weldingPiece->where('welding_qc_by', $request->qc_engineer_id);
            $galvanizationPiece = $galvanizationPiece->where(function($query) use ($request) {
                $query->where('galvanize_send_qc_by', $request->qc_engineer_id)
                    ->orWhere('galvanize_receive_qc_by', $request->qc_engineer_id);
            });
            $paintingPiece      = $paintingPiece->where('paint_qc_by', $request->qc_engineer_id);
            $packingPiece       = $packingPiece->where('packing_qc_by', $request->qc_engineer_id);
            $storingPiece       = $storingPiece->where('storing_qc_by', $request->qc_engineer_id);
            $deliverygPiece     = $deliverygPiece->where('delivery_qc_by', $request->qc_engineer_id);
            $returnPiece        = $returnPiece->where('return_qc_by', $request->qc_engineer_id);

        }

        switch ($request->status_id) {
            case 'all':
                $pieces = $prepPiece->concat($fitUpPiece)
                    ->concat($weldingPiece)
                    ->concat($galvanizationPiece)
                    ->concat($paintingPiece)
                    ->concat($packingPiece)
                    ->concat($storingPiece)
                    ->concat($deliverygPiece)
                    ->concat($returnPiece);
                break;
            case 1: $pieces = $prepPiece; break;
            case 2: $pieces = $fitUpPiece; break;
            case 3: $pieces = $weldingPiece; break;
            case 4: $pieces = $galvanizationPiece; break;
            case 5: $pieces = $paintingPiece; break;
            case 6: $pieces = $packingPiece; break;
            case 7:$pieces = $storingPiece; break;
            case 8: return back()->withErrors(['error_msg' => 'No Qc For Shipping']);
            case 9:
            case 10: $pieces = $deliverygPiece; break;
            case 'return': $pieces = $returnPiece; break;
            default: return back()->withErrors(['error_msg' => 'Invalid status ID']);
        }

        $totalWeight = collect($pieces)->sum(function ($piece) {
            return $piece['mark']['weight'];
        });

        return view('production::reports.qc',compact('start_date','end_date','pieces','totalWeight'));
    }


    public function foremenReport(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        dd($request->all());
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('production::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
