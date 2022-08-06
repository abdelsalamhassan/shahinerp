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
            'Rejected'      => 'Red',
        ];

        if ($request->ajax()) {
            $request->validate([
                'job_id' => 'required|exists:jobs,id',
                'building_id' => 'sometimes|required|exists:buildings,id'
            ]);
            $statuses = Status::withCount(['pieces' => function (Builder $query) use ($request) {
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
            $statuses_rejected = Status::withCount(['pieces' => function (Builder $query) use ($request) {
                $query->where(function ($q) {
                    $q->where('fit_up_qc_status_id', '=', 2);
                });
                $query->orWhere(function ($q) {
                    $q->where('welding_qc_status_id', '=', 2);
                });
                $query->orWhere(function ($q) {
                    $q->orWhere('galvanize_send_qc_status_id', '=', 2);
                });
                $query->orWhere(function ($q) {
                    $q->where('galvanize_receive_qc_status_id', '=', 2);
                });
                $query->orWhere(function ($q) {
                    $q->orWhere('paint_qc_status_id', '=', 2);
                });
                $query->orWhere(function ($q) {
                    $q->orWhere('delivery_qc_status_id', '=', 2);
                });
                $query->orWhere(function ($q) {
                    $q->orWhere('return_qc_status_id', '=', 2);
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
            $statuses_is_galv = Status::withCount(['pieces' => function (Builder $query) use ($request) {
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

            $fitupQB = Piece::where('status_id', '>', 1)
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
                $fitupQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $fitupQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('zone_id', $request->zone_id);
                });
            } else {
                $fitupQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->job_id);
                });
            }

            $rejectedQB = Piece::where('status_id')
                ->orWhere(function ($q) {
                    $q->where('fit_up_qc_status_id', '=', 2);
                })->orWhere(function ($q) {
                    $q->where('welding_qc_status_id', '=', 2);
                })
                ->orWhere(function ($q) {
                    $q->where('galvanize_send_qc_status_id', '=', 2);
                })
                ->orWhere(function ($q) {
                    $q->where('galvanize_receive_qc_status_id', '=', 2);
                })
                ->orWhere(function ($q) {
                    $q->where('paint_qc_status_id', '=', 2);
                })
                ->orWhere(function ($q) {
                    $q->where('delivery_qc_status_id', '=', 2);
                })
                ->orWhere(function ($q) {
                    $q->where('return_qc_status_id', '=', 2);
                });
            if ($request->has('building_id')) {
                $rejectedQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $rejectedQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('zone_id', $request->zone_id);
                });
            } else {
                $rejectedQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->job_id);
                });
            }

            $weldingQB = Piece::where('status_id', '>', 2)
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
                $weldingQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $weldingQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('zone_id', $request->zone_id);
                });
            } else {
                $weldingQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->job_id);
                });
            }

            $galvanizedQB = Piece::where('status_id', '>', 3)
                ->whereHas('mark' ,function (Builder $builder) use ($request) {
                    $builder->where('is_galvanized', 1);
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
                $galvanizedQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('is_galvanized' , 1)->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $galvanizedQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('is_galvanized' , 1)->where('zone_id', $request->zone_id);
                });
            } else {
                $galvanizedQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('is_galvanized' , 1)->where('id', $request->job_id);
                });
            }

            $paintQB = Piece::where('status_id', '>', 4)
                ->whereHas('mark' ,function (Builder $builder) use ($request) {
                   $builder->where('is_painted', 1);
                })
                ->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                })
                ->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
            if ($request->has('building_id')) {
                $paintQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('is_painted' , 1)->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $paintQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('is_painted' , 1)->where('zone_id', $request->zone_id);
                });
            } else {
                $paintQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('is_painted' , 1)->where('id', $request->job_id);
                });
            }

            $shippingQB = Piece::where('status_id', '>', 5)
                ->where(function ($q) {
                    $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id', '!=', 2);
                })
                ->where(function ($q) {
                    $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id', '!=', 2);
                });
            if ($request->has('building_id')) {
                $shippingQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $shippingQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('zone_id', $request->zone_id);
                });
            } else {
                $shippingQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->job_id);
                });
            }

            $deliveryQB = Piece::where('status_id', 7);
            if ($request->has('building_id')) {
                $deliveryQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->building_id);
                });
            } else if ($request->has('zone_id')) {
                $deliveryQB->whereHas('mark.building', function (Builder $builder) use ($request) {
                    $builder->where('zone_id', $request->zone_id);
                });
            } else {
                $deliveryQB->whereHas('mark.building.zone.job', function (Builder $builder) use ($request) {
                    $builder->where('id', $request->job_id);
                });
            }

            $total_piece                 = $statuses->sum('pieces_count');
            $total_piece_galv            = $statuses_is_galv->sum('pieces_count');
            $total_piece_painted         = $statuses_is_painted->sum('pieces_count');
            $total_rejected_pieces       = $statuses_rejected->sum('pieces_count');

            return response()->json(
                [
                    'statuses'        => $statuses,
                    'statuses_reject' => $total_rejected_pieces,
                    'Fit-Up'          => ($fitupQB->count()*100) / $total_piece,
                    'Welding'         => ($weldingQB->count()*100) / $total_piece,
                    'Galvanization'   => ($galvanizedQB->count()*100) / $total_piece_galv,
                    'Painting'        => ($paintQB->count()*100) / $total_piece_painted,
                    'Shipping'        => ($shippingQB->count()*100) / $total_piece,
                    'Delivery'        => ($deliveryQB->count()*100) / $total_piece,
                    'Rejected'        => ($rejectedQB->count()*100) / ($total_piece + $total_rejected_pieces),

                     'fitupQB'      => $fitupQB->count(),
                     'weldingQB'    => $weldingQB->count(),
                     'galvanizedQB' => $galvanizedQB->count(),
                     'paintQB'      => $paintQB->count(),
                     'shippingQB'   => $shippingQB->count(),
                     'deliveryQB'   => $deliveryQB->count(),
                     'rejectedQB'   => $rejectedQB->count(),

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
