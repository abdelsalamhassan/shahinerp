<?php

namespace Modules\Production\Http\Controllers;

use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\MarkPart;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\PreparedPart;
use Modules\Production\Entities\Status;
use Modules\Production\Entities\Zone;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param $builder
     * @param null $jobId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, $jobId=null)
    {
        $pageTitle  = "Production Dashboard";
        if ((Auth::user()->hasPermission('Production', 'Create'))) {
            $jobs = Job::with('zones.buildings', 'contract')->latest()->get();
            $colors = [
                'Preparation' => '#34abeb',
                'Fit-Up' => 'orange',
                'Welding' => 'Brown',
                'Galvanization' => '#72720D',
                'Painting' => 'slateblue',
                'Packing' => '#34568B',
//                'Storing' => '#ea7d7d',
                'Shipping' => '#778890',
                'Delivery' => '#b2c326',
                'Delivered' => 'Green',
                'Rejected' => 'Red'
            ];
            if ($request->ajax()) {
                $request->validate([
                    'job_id' => 'required|exists:jobs,id',
                    'building_id' => 'sometimes|required|exists:buildings,id'
                ]);


                /**********         get total piece count and weight in each status     **********/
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

                if ($request->has('building_id')) {
                    $piecesQuery->groupBy('building_id');
                    $piecesQuery->Where('building_id', $request->building_id);
                    $colsArray[] = 'building_id';
                    $released_at = Building::where('id', $request->building_id)->pluck('created_at')->first()->toDateString();
                } else if ($request->has('zone_id')) {
                    $piecesQuery->groupBy('zone_id');
                    $piecesQuery->Where('zone_id', $request->zone_id);
                    $colsArray[] = 'zone_id';
                    $released_at = Zone::where('id', $request->zone_id)->pluck('created_at')->first()->toDateString();
                } else if ($request->has('job_id')) {
                    $piecesQuery->groupBy('job_id');
                    $piecesQuery->Where('job_id', $request->job_id);
                    $colsArray[] = 'job_id';
                    $released_at = Job::where('id', $request->job_id)->pluck('created_at')->first()->toDateString();
                }

                $jobNotes = Job::where('id', $request->job_id)->pluck('project_notes')->first() ?? '';

                $total_pieces_count = $piecesQuery->count();
                $total_fitup_welding_pieces_count = (clone $piecesQuery)->where('is_fitup', true)->count();
                $total_galv_pieces_count = (clone $piecesQuery)->where('is_galvanized', true)->count();
                $total_paint_pieces_count = (clone $piecesQuery)->where('is_painted', true)->count();

                // Calculate total parts needed for the job
                $totalPartsNeeded = DB::table('piece_marks')
                    ->selectRaw('SUM(mark_parts.quantity * COALESCE(piece_counts.piece_count, 0)) AS total_parts_needed')
                    ->join('buildings', 'piece_marks.building_id', '=', 'buildings.id')
                    ->join('zones', 'buildings.zone_id', '=', 'zones.id')
                    ->join('jobs', 'zones.job_id', '=', 'jobs.id')
                    ->leftJoin(DB::raw('(SELECT mark_id, COUNT(*) as piece_count FROM pieces WHERE deleted_at IS NULL GROUP BY mark_id) as piece_counts'), 'piece_marks.id', '=', 'piece_counts.mark_id')
                    ->leftJoin('mark_parts', 'piece_marks.id', '=', 'mark_parts.mark_id')
                    ->whereNull('mark_parts.deleted_at')
                    ->whereNull('piece_marks.deleted_at')
                    ->whereNull('buildings.deleted_at')
                    ->whereNull('zones.deleted_at')
                    ->whereNull('jobs.deleted_at')
                    ->where('jobs.id', $request->job_id)
                    ->value('total_parts_needed');

                $totalCompletedParts = PreparedPart::where('job_id', $request->job_id)
                    ->sum('quantity');
                // Calculate the percentage of completed parts
                if ($totalPartsNeeded > 0) {
                    $partPercentageCompleted = ($totalCompletedParts / $totalPartsNeeded) * 100;

                } else {
                    $partPercentageCompleted = 0; // Prevent division by zero

                }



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
                    ->whereNotIn('statuses.name', ['Storing'])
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
                /**********         get total piece count and weight when piece need paint    **********/
                $statuses_is_painted = (clone $statusPieces)->where('is_painted', 1)->get();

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
//                $storingQB = (clone $acceptedPieces)->where('status_id', '>', 7)->select($colsArray);

                $shippingQB = (clone $acceptedPieces)->where('status_id', '>', 8)->select($colsArray);

                $deliveryQB = (clone $acceptedPieces)->where('status_id', 10)->select($colsArray);
                $deliveryQCQB = (clone $acceptedPieces)->where('status_id', 9)->whereNotNull('delivery_date')->whereNull('delivery_qc_date')->select($colsArray);

                $statuses = $qbuilder->get();
                $statuses_rejected = $rejectedQBuilder->get();
                $rejectedTotalWeight = $statuses_rejected->sum('total_weight');
                $total_piece = $statuses->sum('pieces_count');
                $galvanized_pieces_count = $statuses_is_galv->sum('pieces_count');

                $total_pro_pieces_weight =(clone $piecesQuery)->sum('weight');

               // Prepare the base query
                $piecesQuery2 = DB::table('pieces')
                    ->join('piece_marks', 'pieces.mark_id', '=', 'piece_marks.id')
                    ->join('buildings', 'buildings.id', '=', 'piece_marks.building_id')
                    ->join('zones', 'zones.id', '=', 'buildings.zone_id')
                    ->join('jobs', 'jobs.id', '=', 'zones.job_id')
                    ->whereNull('pieces.deleted_at')
                    ->whereNull('piece_marks.deleted_at')
                    ->whereNull('buildings.deleted_at')
                    ->whereNull('zones.deleted_at')
                    ->whereNull('jobs.deleted_at');


                if ($request->has('building_id')) {
                    $piecesQuery2->where('buildings.id', $request->building_id);
                } elseif ($request->has('zone_id')) {
                    $piecesQuery2->where('zones.id', $request->zone_id);
                } elseif ($request->has('job_id')) {
                    $piecesQuery2->where('jobs.id', $request->job_id);
                }
                // Calculate Actual Time That Foremen Take ( Man Power )
                 /*$actualDurationQuery = clone $piecesQuery2->select(
                    DB::raw('SUM(CASE WHEN pieces.preparation_qc_status_id IN (1, 2)
                      THEN TIMESTAMPDIFF(SECOND, pieces.created_at, pieces.preparation_qc_date)
                      ELSE 0 END) AS preparation_duration'),

                    DB::raw('SUM(CASE WHEN pieces.fit_up_qc_status_id IN (1, 2)
                      THEN TIMESTAMPDIFF(SECOND, pieces.preparation_qc_date, pieces.fit_up_qc_date)
                      ELSE 0 END) AS fit_up_duration'),

                    DB::raw('SUM(CASE WHEN pieces.welding_qc_status_id IN (1, 2)
                      THEN TIMESTAMPDIFF(SECOND, COALESCE(pieces.fit_up_qc_date, pieces.preparation_qc_date), pieces.welding_qc_date)
                      ELSE 0 END) AS welding_duration'),

                    DB::raw('SUM(CASE WHEN pieces.galvanize_receive_qc_status_id IN (1, 2)
                      THEN TIMESTAMPDIFF(SECOND, COALESCE(pieces.welding_qc_date, pieces.fit_up_qc_date, pieces.preparation_qc_date), pieces.galvanize_receive_qc_date)
                      ELSE 0 END) AS galvanize_duration'),

                    DB::raw('SUM(CASE WHEN pieces.paint_qc_status_id IN (1, 2)
                      THEN TIMESTAMPDIFF(SECOND, COALESCE(pieces.galvanize_receive_qc_date, pieces.welding_qc_date, pieces.fit_up_qc_date, pieces.preparation_qc_date), pieces.paint_qc_date)
                      ELSE 0 END) AS paint_duration'),

                    DB::raw('SUM(TIMESTAMPDIFF(SECOND, COALESCE(pieces.paint_qc_date, pieces.galvanize_receive_qc_date, pieces.welding_qc_date, pieces.fit_up_qc_date, pieces.preparation_qc_date), pieces.packing_date)) AS packing_duration'),

                    DB::raw('SUM(TIMESTAMPDIFF(SECOND, pieces.packing_date, pieces.shipping_date)) AS shipping_duration'),

                    DB::raw('SUM(CASE WHEN pieces.delivery_qc_status_id IN (1, 2)
                      THEN TIMESTAMPDIFF(SECOND, pieces.shipping_date, pieces.delivery_qc_date)
                      ELSE 0 END) AS delivery_duration')
                );*/



                // Calculate duration that every status start until it finished
                $durationQuery = clone $piecesQuery2->select(
                    DB::raw('(CASE WHEN pieces.preparation_qc_status_id IN (1,2) AND  EXISTS (SELECT 1 FROM pieces WHERE preparation_qc_date IS NULL)
                                   THEN TIMESTAMPDIFF(SECOND, MIN(pieces.created_at), MAX(pieces.preparation_qc_date))
                                   ELSE  TIMESTAMPDIFF(SECOND, MIN(pieces.created_at), NOW()) END)
                                   AS preparation_duration'),

                    DB::raw('( CASE  WHEN pieces.fit_up_qc_status_id IN (1, 2)
                                          AND  EXISTS (SELECT 1 FROM pieces WHERE fit_up_qc_date IS NULL AND piece_marks.is_fitup = 1)
                                           THEN TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), MAX(pieces.fit_up_qc_date))
                                           ELSE TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), NOW())
                                    END )  AS fit_up_duration'),

                    DB::raw('( CASE WHEN pieces.welding_qc_status_id IN (1, 2) AND  EXISTS (SELECT 1 FROM pieces WHERE ( welding_qc_date IS NULL AND piece_marks.is_fitup = 1) )
                                THEN TIMESTAMPDIFF(SECOND, MIN(pieces.fit_up_qc_date), MAX(pieces.welding_qc_date))
                            WHEN EXISTS (SELECT 1 FROM pieces WHERE welding_qc_date IS NULL)
                                THEN TIMESTAMPDIFF(SECOND, MIN(pieces.fit_up_qc_date), NOW())
                            WHEN EXISTS (SELECT 1 FROM pieces WHERE fit_up_qc_date IS NULL AND piece_marks.is_fitup = 0)  AND EXISTS (SELECT 1 FROM pieces WHERE welding_qc_date IS NULL)
                                THEN TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), NOW())
                            ELSE TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), MAX(pieces.welding_qc_date))
                        END ) AS welding_duration'),
                    DB::raw('(CASE
                        WHEN piece_marks.is_galvanized = 1 THEN
                            CASE
                                WHEN pieces.galvanize_receive_qc_status_id IN (1, 2)
                                    AND EXISTS (SELECT 1 FROM pieces WHERE galvanize_receive_qc_date IS NULL AND piece_marks.is_galvanized = 1)
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.welding_qc_date), MAX(pieces.galvanize_receive_qc_date))
                                WHEN NOT EXISTS (SELECT 1 FROM pieces WHERE galvanize_receive_qc_date IS NULL AND piece_marks.is_galvanized = 1)
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.welding_qc_date), NOW())
                                WHEN NOT EXISTS (SELECT 1 FROM pieces WHERE welding_qc_date IS NULL AND piece_marks.is_fitup = 1)
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.fit_up_qc_date), MAX(pieces.galvanize_receive_qc_date))
                                WHEN NOT EXISTS (SELECT 1 FROM pieces WHERE galvanize_receive_qc_date IS NULL AND piece_marks.is_galvanized = 1)
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.fit_up_qc_date), NOW())
                                WHEN EXISTS (SELECT 1 FROM pieces WHERE fit_up_qc_date IS NULL AND piece_marks.is_fitup = 0)
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), MAX(pieces.galvanize_receive_qc_date))
                                WHEN EXISTS (SELECT 1 FROM pieces WHERE galvanize_receive_qc_date IS NULL AND piece_marks.is_galvanized = 1)
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), NOW())
                                ELSE TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), NOW())
                            END
                        ELSE 0
                    END) AS galvanize_duration'),

                   DB::raw(' CASE      WHEN pieces.paint_qc_status_id IN (1, 2)
                                        AND  EXISTS (SELECT 1 FROM pieces WHERE paint_qc_date IS NULL)
                                        AND EXISTS (SELECT 1 FROM pieces WHERE galvanize_receive_qc_date IS NOT NULL AND galvanize_receive_qc_status_id IN (1, 2))
                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.galvanize_receive_qc_date), MAX(pieces.paint_qc_date))

                                    WHEN EXISTS (SELECT 1 FROM pieces WHERE welding_qc_date IS NOT NULL )
                                            THEN
                                                CASE
                                                    WHEN EXISTS (SELECT 1 FROM pieces WHERE paint_qc_date IS NULL )
                                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.welding_qc_date), NOW())
                                                    ELSE
                                                        TIMESTAMPDIFF(SECOND, MIN(pieces.welding_qc_date), MAX(pieces.paint_qc_date))
                                                END

                                    WHEN  EXISTS (SELECT 1 FROM pieces WHERE welding_qc_date IS NOT NULL)
                                            THEN
                                                CASE
                                                    WHEN EXISTS (SELECT 1 FROM pieces WHERE paint_qc_date IS NULL )
                                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.fit_up_qc_date), NOW())
                                                    ELSE
                                                        TIMESTAMPDIFF(SECOND, MIN(pieces.fit_up_qc_date), MAX(pieces.paint_qc_date))
                                                END

                                    WHEN EXISTS (SELECT 1 FROM pieces WHERE fit_up_qc_date IS NULL )
                                            THEN
                                                CASE
                                                   WHEN EXISTS (SELECT 1 FROM pieces WHERE paint_qc_date IS NULL )
                                                        THEN TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), NOW())
                                                    ELSE
                                                        TIMESTAMPDIFF(SECOND, MIN(pieces.preparation_qc_date), MAX(pieces.paint_qc_date))
                                                END

                                    ELSE TIMESTAMPDIFF(SECOND, MIN(pieces.galvanize_receive_qc_date), NOW())
                                END AS paint_duration'),


                    DB::raw('(CASE
                                WHEN EXISTS (SELECT 1 FROM pieces WHERE packing_date IS NULL)
                                 THEN TIMESTAMPDIFF(SECOND, MIN(pieces.paint_qc_date), MAX(pieces.packing_date))

                                 WHEN   EXISTS (SELECT 1 FROM pieces WHERE paint_qc_date IS NULL AND piece_marks.is_painted = 0)
                                    THEN
                                        CASE
                                           WHEN EXISTS (SELECT 1 FROM pieces WHERE packing_date IS NULL)
                                                THEN TIMESTAMPDIFF(SECOND, MIN(pieces.galvanize_receive_qc_date), NOW())
                                            ELSE
                                                TIMESTAMPDIFF(SECOND, MIN(pieces.galvanize_receive_qc_date), MAX(pieces.packing_date))
                                        END
                                ELSE TIMESTAMPDIFF(SECOND, MIN(pieces.paint_qc_date), NOW())
                                END) AS packing_duration'),

                    DB::raw('(CASE WHEN EXISTS (SELECT 1 FROM pieces WHERE shipping_date IS NULL)
                            THEN TIMESTAMPDIFF(SECOND, MIN(pieces.packing_date), MAX(pieces.shipping_date))
                        ELSE
                            TIMESTAMPDIFF(SECOND, MIN(pieces.packing_date), NOW())
                    END) AS shipping_duration'),

                    DB::raw('(CASE WHEN  pieces.delivery_qc_status_id IN (1, 2)
                                 AND EXISTS (SELECT 1 FROM pieces WHERE delivery_qc_date IS NULL)
                                  THEN TIMESTAMPDIFF(SECOND, MIN(pieces.shipping_date), MAX(pieces.delivery_qc_date))
                             ELSE 0
                             END) AS delivery_duration')


                );


                $calculateTimes = $durationQuery->get();
//                $calculateTimes = $actualDurationQuery->get();

                foreach ($calculateTimes as $result) {
                    $durations = collect($result)->map(function ($duration) {
                        return CarbonInterval::seconds($duration);
                    });

                    $formattedDurations = $durations->map(function ($duration) {
                        return $duration->cascade()->format('%d D, %h hour, %i minutes, %s S');
                    });

                    $result->preparation_duration_formatted = $formattedDurations->get('preparation_duration');
                    $result->fitup_duration_formatted = $formattedDurations->get('fit_up_duration');
                    $result->welding_duration_formatted = $formattedDurations->get('welding_duration');
                    $result->galvanize_duration_formatted = $formattedDurations->get('galvanize_duration');
                    $result->paint_duration_formatted = $formattedDurations->get('paint_duration');
                    $result->packing_duration_formatted = $formattedDurations->get('packing_duration');
                    $result->shipping_duration_formatted = $formattedDurations->get('shipping_duration');
                    $result->delivery_duration_formatted = $formattedDurations->get('delivery_duration');
                }


                return response()->json(
                    [

                        'statuses' => $statuses,
                        'statuses_reject_count' => $statuses_rejected->sum('pieces_count'),

                        'preparationWeight' => $preparationQB->get()->sum('total_weight'),
                        'fitUpWeight' => $fitupQB->get()->sum('total_weight'),
                        'weldingWeight' => $weldingQB->get()->sum('total_weight'),
                        'galvanizedWeight' => $galvanizedQB->get()->sum('total_weight'),
                        'paintWeight' => $paintQB->get()->sum('total_weight'),
                        'packingWeight' => $packingQB->get()->sum('total_weight'),
//                        'storingWeight' => $storingQB->get()->sum('total_weight'),
                        'shippingWeight' => $shippingQB->get()->sum('total_weight'),
                        'deliveryWeight' => $deliveryQB->get()->sum('total_weight'),
                        'rejectedWeight' => $rejectedTotalWeight,

                        'rejectedTotalWeight' => $rejectedTotalWeight,
                        'Preparation' => ($preparationQB->count() * 100) / $total_piece,
                        'Fit-Up' => ($total_fitup_welding_pieces_count>0)?($fitupQB->count() * 100) / $total_fitup_welding_pieces_count:0,
                        'Welding' => ($total_fitup_welding_pieces_count>0)?($weldingQB->count() * 100) / $total_fitup_welding_pieces_count:0,
                        'Galvanization' => ($galvanized_pieces_count>0)?($galvanizedQB->count() * 100) / $total_galv_pieces_count:0,
                        'Painting' => ($total_paint_pieces_count>0) ?($paintQB->count() * 100) / $total_paint_pieces_count:0,
                        'Packing' => ($packingQB->count() * 100) / $total_piece,
//                        'Storing' => ($storingQB->count() * 100) / $total_piece,
                        'Shipping' => ($shippingQB->count() * 100) / $total_piece,
                        'Delivery' => ($deliveryQB->count() * 100) / $total_piece,
                        'Rejected' => ($statuses_rejected->sum('pieces_count') * 100) / ($total_piece + $statuses_rejected->sum('pieces_count')),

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
//                        'storingQB' => $storingQB->count(),
                        'shippingQB' => $shippingQB->count(),
                        'deliveryQB' => $deliveryQB->count(),
                        'deliveryQCQB' => $deliveryQCQB->count(),

                        'total_pro_pieces_weight' => $total_pro_pieces_weight,
                        'total_pieces_count' => $total_pieces_count,
                        'total_fitup_welding_pieces_count' => $total_fitup_welding_pieces_count,
                        'total_galv_pieces_count' => $total_galv_pieces_count,
                        'total_paint_pieces_count' => $total_paint_pieces_count,
                        'released_at' => $released_at,
                        'jobNotes' => $jobNotes,

                        'totalCompletedParts'    =>$totalCompletedParts,
                        'totalPartsNeeded'       =>$totalPartsNeeded,
                        'partPercentageCompleted'=>$partPercentageCompleted,
                        'calculateTimes'=>$calculateTimes,

                    ]);
            }
            return view('production::index', compact('pageTitle', 'jobs', 'colors'));
        }
        elseif (Auth::user()->hasPermission('Production', 'Read')) {
            return view('production::welcome', compact('pageTitle'));
        }
        else {
            abort(403);
        }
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
