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
            $qbuilder = DB::table('statuses')
                ->join('pieces' , 'statuses.id' , '=' , 'pieces.status_id','left')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id','left')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id','left')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id','left')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id','left')
                ->select('statuses.name', DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->whereNull('pieces.deleted_at')
                ->whereNull('piece_marks.deleted_at')
                ->whereNull('buildings.deleted_at')
                ->whereNull('zones.deleted_at')
                ->whereNull('jobs.deleted_at')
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
                })
                ->groupBy('statuses.id')
                ->orderBy('statuses.id','asc');
            if ($request->has('building_id')) {
                $qbuilder->where(function($query) use($request){
                    $query->whereNull('building_id')->orWhere('building_id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $qbuilder->where(function($query) use($request){
                    $query->whereNull('zone_id')->orWhere('zone_id', $request->zone_id);
                });
            } else {
                $qbuilder->where(function($query) use($request){
                    $query->whereNull('job_id')->orWhere('job_id', $request->job_id);
                });
            }

            /**********         get total piece count and weight in rejected status    **********/
            //            $statuses_rejected = Status::withCount(['pieces' => function (Builder $query) use ($request) {
//                $query->where(function ($q) {
//                    $q->where('fit_up_qc_status_id', '=', 2);
//                });
//                $query->orWhere(function ($q) {
//                    $q->where('welding_qc_status_id', '=', 2);
//                });
//                $query->orWhere(function ($q) {
//                    $q->orWhere('galvanize_send_qc_status_id', '=', 2);
//                });
//                $query->orWhere(function ($q) {
//                    $q->where('galvanize_receive_qc_status_id', '=', 2);
//                });
//                $query->orWhere(function ($q) {
//                    $q->orWhere('paint_qc_status_id', '=', 2);
//                });
//                $query->orWhere(function ($q) {
//                    $q->orWhere('delivery_qc_status_id', '=', 2);
//                });
//                $query->orWhere(function ($q) {
//                    $q->orWhere('return_qc_status_id', '=', 2);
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
            $rejectedQBuilder = DB::table('statuses')
                ->join('pieces' , 'statuses.id' , '=' , 'pieces.status_id')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select('statuses.name', DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->whereNull('pieces.deleted_at')
                ->whereNull('piece_marks.deleted_at')
                ->whereNull('buildings.deleted_at')
                ->whereNull('zones.deleted_at')
                ->whereNull('jobs.deleted_at')
                ->where('fit_up_qc_status_id', '=', 2)
                ->orWhere('welding_qc_status_id', '=', 2)
                ->orWhere('galvanize_send_qc_status_id', '=', 2)
                ->orWhere('galvanize_receive_qc_status_id', '=', 2)
                ->orWhere('paint_qc_status_id', '=', 2)
                ->orWhere('delivery_qc_status_id', '=', 2)
                ->orWhere('return_qc_status_id', '=', 2)
                ->groupBy('status_id');
            if ($request->has('building_id')) {
                $rejectedQBuilder->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                $rejectedQBuilder->where('zone_id', $request->zone_id);
            } else {
                $rejectedQBuilder->where('job_id', $request->job_id);
            }
//            dd($rejectedQBuilder);
            /**********         get total piece count and weight when piece need galvanization    **********/
            $statuses_is_galv    = Status::withCount(['pieces' => function (Builder $query) use ($request) {
                $query->where(function ($q) {
                    $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
                $query->whereHas('mark' ,function (Builder $builder) use ($request) {
                    $builder->where('is_galvanized', 1);
                });
                if ($request->has('building_id')) {
                    $query->whereHas('mark', function (Builder $builder) use ($request) {
                        $builder->where('building_id', $request->building_id);
                    });
                } else if ($request->has('zone_id')) {
                    $query->whereHas('mark.building', function (Builder $builder) use ($request) {
                        $builder->where('zone_id', $request->zone_id);
                    });
                } else {
                    $query->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                        $builder->where('id', $request->job_id);
                    });
                }
            }])->get();
            /**********         get total piece count and weight when piece need paint    **********/
            $statuses_is_painted = Status::withCount(['pieces' => function (Builder $query) use ($request) {
                $query->where(function ($q) {
                    $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                });
                $query->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
                $query->whereHas('mark' ,function (Builder $builder) use ($request) {
                    $builder->where('is_painted', 1);
                });
                if ($request->has('building_id')) {
                    $query->whereHas('mark', function (Builder $builder) use ($request) {
                        $builder->where('building_id', $request->building_id);
                    });
                } else if ($request->has('zone_id')) {
                    $query->whereHas('mark.building', function (Builder $builder) use ($request) {
                        $builder->where('zone_id', $request->zone_id);
                    });
                } else {
                    $query->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                        $builder->where('id', $request->job_id);
                    });
                }
            }])->get();


            $fitupQB = DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->where('status_id', '>', 1)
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
                if ($request->has('building_id')) {
                    $fitupQB->where('building_id', $request->building_id);
                } else if ($request->has('zone_id')) {
                    $fitupQB->where('zone_id', $request->zone_id);
                } else {
                    $fitupQB->where('job_id', $request->job_id);
                }

            $rejectedQB = DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->orWhere('fit_up_qc_status_id', '=', 2)
                ->orWhere('welding_qc_status_id', '=', 2)
                ->orWhere('galvanize_send_qc_status_id', '=', 2)
                ->orWhere('galvanize_receive_qc_status_id', '=', 2)
                ->orWhere('paint_qc_status_id', '=', 2)
                ->orWhere('delivery_qc_status_id', '=', 2)
                ->orWhere('return_qc_status_id', '=', 2);
            if ($request->has('building_id')) {
                    $rejectedQB->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                $rejectedQB->where('zone_id', $request->zone_id);
            } else {
                $rejectedQB->where('job_id', $request->job_id);
            }

            $weldingQB = DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                -> where('status_id', '>', 2)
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
            if ($request->has('building_id')) {
                    $weldingQB->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                    $weldingQB->where('zone_id', $request->zone_id);
            } else {
                    $weldingQB->where('job_id', $request->job_id);
            }

            $galvanizedQB = DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->where('status_id', '>', 3)
                ->where('is_galvanized', 1)
                ->where(function ($q) {
                    $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id', '!=', 2);
                })
                ->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                })
                ->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
            if ($request->has('building_id')) {
                $galvanizedQB->where('is_galvanized' , 1)->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                $galvanizedQB->where('is_galvanized' , 1)->where('zone_id', $request->zone_id);
            } else {
                    $galvanizedQB->where('is_galvanized' , 1)->where('job_id', $request->job_id);
            }

            $paintQB =  DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->where('status_id', '>', 4)
                ->where('is_painted', 1)
                ->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                })
                ->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
            if ($request->has('building_id')) {
                $paintQB->where('is_painted' , 1)->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                $paintQB->where('is_painted' , 1)->where('zone_id', $request->zone_id);
            } else {
                $paintQB->where('is_painted' , 1)->where('job_id', $request->job_id);
            }

            $shippingQB = DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->where('status_id', '>', 5)
                ->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                })
                ->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
            if ($request->has('building_id')) {
                    $builder->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                    $builder->where('zone_id', $request->zone_id);
            } else {
                    $builder->where('job_id', $request->job_id);
            }

            $deliveryQB = DB::table('pieces')
                ->join('piece_marks','pieces.mark_id' , '=' , 'piece_marks.id')
                ->join('statuses' , 'pieces.status_id' , '=','statuses.id')
                ->join('buildings','buildings.id' , '=' , 'piece_marks.building_id')
                ->join('zones','zones.id' , '=' , 'buildings.zone_id')
                ->join('jobs','jobs.id' , '=' , 'zones.job_id')
                ->select(DB::raw('SUM(piece_marks.weight) As total_weight'), DB::raw("count(pieces.id) as pieces_count"))
                ->where('status_id', 7);
            if ($request->has('building_id')) {
                    $builder->where('building_id', $request->building_id);
            } else if ($request->has('zone_id')) {
                    $builder->where('zone_id', $request->zone_id);
            } else {
                    $builder->where('job_id', $request->job_id);
            }


            $statuses            = $qbuilder->get();
            $statuses_rejected   = $rejectedQBuilder->get();
            $rejectedTotalWeight = $statuses_rejected->sum('total_weight');
            $total_piece         = $statuses->sum('pieces_count');

            return response()->json(
                [
                    'statuses'              => $statuses,
                    'statuses_reject_count' => $statuses_rejected->sum('pieces_count'),
//                    'statuses_rejected'   => $statuses_rejected,

                    'fitUpWeight'           => $fitupQB->get()->sum('total_weight'),
                    'weldingWeight'         => $weldingQB->get()->sum('total_weight'),
                    'galvanizedWeight'      => $galvanizedQB->get()->sum('total_weight'),
                    'paintWeight'           => $paintQB->get()->sum('total_weight'),
                    'shippingWeight'        => $shippingQB->get()->sum('total_weight'),
                    'deliveryWeight'        => $deliveryQB->get()->sum('total_weight'),
                    'rejectedWeight'        => $rejectedQB->get()->sum('total_weight'),

                    'rejectedTotalWeight'    => $rejectedTotalWeight,
                    'Fit-Up'                => ($fitupQB->count()*100) / $total_piece,
                    'Welding'               => ($weldingQB->count()*100) / $total_piece,
                    'Galvanization'         => ($galvanizedQB->count()*100) / $statuses_is_galv->sum('pieces_count'),
                    'Painting'              => ($paintQB->count()*100) / $statuses_is_painted->sum('pieces_count'),
                    'Shipping'              => ($shippingQB->count()*100) / $total_piece,
                    'Delivery'              => ($deliveryQB->count()*100) / $total_piece,
                    'Rejected'              => ($rejectedQB->count()*100) / ($total_piece + $statuses_rejected->sum('pieces_count')),

                     'fitupQB'              => $fitupQB->count(),
                     'weldingQB'            => $weldingQB->count(),
                     'galvanizedQB'         => $galvanizedQB->count(),
                     'paintQB'              => $paintQB->count(),
                     'shippingQB'           => $shippingQB->count(),
                     'deliveryQB'           => $deliveryQB->count(),
//                     'rejectedQB'   => $rejectedQB->count(),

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
