<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\Status;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param $builder
     * @param null $jobId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Builder $builder, $jobId=null , Request $request)
    {

        $pageTitle  = "Production Dashboard";
        $jobs       = Job::with('zones.buildings','contract')->latest()->get();
        $colors = [
            'Fit-Up'        => 'orange',
            'Welding'       => 'wheat',
            'Galvanization' => 'powderblue',
            'Painting'      => 'slateblue',
            'Shipping'      => 'pink',
            'Delivery'      => '#b2c326',
            'Delivered'     => 'Green',
            'Rejected'      => 'Red'
        ];
        if ($request->ajax()) {
            $request->validate([
                'job_id' => 'required|exists:jobs,id',
                'building_id' => 'sometimes|required|exists:buildings,id'
            ]);
              //            $statuses = Status::withCount(['pieces' => function (Builder $query) use ($request) {
//                $query->where(function ($q) {
//                    $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id', '!=', 2);
//                });
//                $query->where(function ($q) {
//                    $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id', '!=', 2);
//                });
//                $query->where(function ($q) {
//                    $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id', '!=', 2);
//                });
//                $query->where(function ($q) {
//                    $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id', '!=', 2);
//                });
//                $query->where(function ($q) {
//                    $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
//                });
//                $query->where(function ($q) {
//                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
//                });
//                $query->where(function ($q) {
//                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
//                });
//                if ($request->has('building_id')) {
//                    $query->whereHas('mark', function (Builder $builder) use ($request) {
//                        $builder->where('building_id', $request->building_id);
//                    });
//                } else if ($request->has('zone_id')) {
//                    $query->whereHas('mark.building', function (Builder $builder) use ($request) {
//                        $builder->where('zone_id', $request->zone_id);
//                    });
//                } else {
//                    $query->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
//                        $builder->where('id', $request->job_id);
//                    });
//                }
//            }])->get();
            /**********         get total piece count and weight in each status     **********/
            $colsArray      =   [DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count")];
            $piecesQuery    =   DB::table('pieces' )//, ,'left'
                                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                                ->whereNull('pieces.deleted_at')
                                ->whereNull('piece_marks.deleted_at')
                                ->whereNull('buildings.deleted_at')
                                ->whereNull('zones.deleted_at')
                                ->whereNull('jobs.deleted_at');
                                if ($request->has('building_id')) {
                                    $piecesQuery->groupBy('building_id');
                                    $piecesQuery->Where('building_id', $request->building_id);
                                    $colsArray[]='building_id';
                                }else  if ($request->has('zone_id')) {
                                    $piecesQuery->groupBy('zone_id');
                                    $piecesQuery->Where('zone_id', $request->zone_id);
                                    $colsArray[]='zone_id';
                                }else if ($request->has('job_id')) {
                                    $piecesQuery->groupBy('job_id');
                                    $piecesQuery->Where('job_id', $request->job_id);
                                    $colsArray[]='job_id';
                                }

            $acceptedPieces =   (clone $piecesQuery)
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
                                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                                })
                                ->where(function ($q) {
                                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                                });
            $statusPieces   =   (clone $acceptedPieces)
                                ->groupBy('status_id')
                                ->select(array_merge($colsArray,['status_id']));

            $qbuilder       =   DB::table('statuses') ->joinSub($statusPieces, 'pieces_totals', function ($join) {
                                    $join->on('statuses.id' , '=' , 'pieces_totals.status_id');
                                },null,null,'left')
                                ->select('statuses.name',DB::raw('coalesce(total_weight,0) As total_weight'), DB::raw("coalesce(pieces_count,0) as pieces_count"))
                                ->orderBy('statuses.id','asc');

            /**********         get total piece count and weight in rejected status    **********/
            $rejectedQBuilder = (clone $piecesQuery)->where(function($query){
                $query->where('fit_up_qc_status_id', '=', 2)
                ->orWhere('welding_qc_status_id', '=', 2)
                ->orWhere('galvanize_send_qc_status_id', '=', 2)
                ->orWhere('galvanize_receive_qc_status_id', '=', 2)
                ->orWhere('paint_qc_status_id', '=', 2)
                ->orWhere('delivery_qc_status_id', '=', 2)
                ->orWhere('return_qc_status_id', '=', 2);
            })
            ->select($colsArray);
            /**********         get total piece count and weight when piece need galvanization    **********/
            $statuses_is_galv    = (clone $statusPieces)->where('is_galvanized', 1)->get();
            /**********         get total piece count and weight when piece need paint    **********/
            $statuses_is_painted    = (clone $statusPieces)->where('is_painted', 1)->get();


            $fitupQB        = (clone $acceptedPieces)->where('status_id', '>', 1)->select($colsArray);
            $weldingQB      = (clone $acceptedPieces)->where('status_id', '>', 2)->select($colsArray);
            $galvanizedQB   = (clone $acceptedPieces)->where('is_galvanized', 1)->where('status_id', '>', 3)->select($colsArray);
            $paintQB        = (clone $acceptedPieces)->where('is_painted', 1)->where('status_id', '>', 4)->select($colsArray);
            $shippingQB     = (clone $acceptedPieces)->where('status_id', '>', 5)->select($colsArray);
            $deliveryQB     = (clone $acceptedPieces)->where('status_id', 7)->select($colsArray);

//            return response()->json($fitupQB->get());
            $statuses            = $qbuilder->get();
            $statuses_rejected   = $rejectedQBuilder->get();
            $rejectedTotalWeight = $statuses_rejected->sum('total_weight');
            $total_piece         = $statuses->sum('pieces_count');

            return response()->json(
                [
                    'statuses'              => $statuses,
                    'statuses_reject_count' => $statuses_rejected->sum('pieces_count'),

                    'fitUpWeight'           => $fitupQB->get()->sum('total_weight'),
                    'weldingWeight'         => $weldingQB->get()->sum('total_weight'),
                    'galvanizedWeight'      => $galvanizedQB->get()->sum('total_weight'),
                    'paintWeight'           => $paintQB->get()->sum('total_weight'),
                    'shippingWeight'        => $shippingQB->get()->sum('total_weight'),
                    'deliveryWeight'        => $deliveryQB->get()->sum('total_weight'),
                    'rejectedWeight'        => $rejectedTotalWeight,

                    'rejectedTotalWeight'    => $rejectedTotalWeight,
                    'Fit-Up'                => ($fitupQB->count()*100) / $total_piece,
                    'Welding'               => ($weldingQB->count()*100) / $total_piece,
                    'Galvanization'         => ($galvanizedQB->count()*100) / $statuses_is_galv->sum('pieces_count'),
                    'Painting'              => ($paintQB->count()*100) / $statuses_is_painted->sum('pieces_count'),
                    'Shipping'              => ($shippingQB->count()*100) / $total_piece,
                    'Delivery'              => ($deliveryQB->count()*100) / $total_piece,
                    'Rejected'              => ($statuses_rejected->sum('pieces_count')*100) / ($total_piece + $statuses_rejected->sum('pieces_count')),

                     'fitupQB'              => $fitupQB->count(),
                     'weldingQB'            => $weldingQB->count(),
                     'galvanizedQB'         => $galvanizedQB->count(),
                     'paintQB'              => $paintQB->count(),
                     'shippingQB'           => $shippingQB->count(),
                     'deliveryQB'           => $deliveryQB->count(),

                ]);
        }

        return view('production::index',compact('pageTitle','jobs','colors'));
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
    public function store(Request $request)
    {
        //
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
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
