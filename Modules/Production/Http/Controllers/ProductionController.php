<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Status;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index($jobId=null)
    {
        $pageTitle  = "Production Dashboard";
        $jobs       = Job::with('zones.buildings','contract')->latest()->get();
        $colors = [
            'Fit-Up'        => 'orange',
            'Welding'       => 'blue',
            'Galvanization' => 'magenta',
            'Painting'      => 'purple',
            'Shipping'      => 'pink',
            'Delivery'      => 'lightblue',
            'Delivered'     => 'Green',
        ];
        $statuses    = Status::withCount(['pieces'=>function(Builder $query) use($jobId){
            $query->where(function($q){
                $q->whereNull('fit_up_qc_status_id')->orWhere('fit_up_qc_status_id',               '!=', 2);
            });
            $query->where(function($q){
                $q->whereNull('welding_qc_status_id')->orWhere('welding_qc_status_id',              '!=', 2);
            });
            $query->where(function($q){
                $q->whereNull('galvanize_send_qc_status_id')->orWhere('galvanize_send_qc_status_id',       '!=', 2);
            });
            $query->where(function($q){
                $q->whereNull('galvanize_receive_qc_status_id')->orWhere('galvanize_receive_qc_status_id',    '!=', 2);
            });
            $query->where(function($q){
                $q->whereNull('paint_qc_status_id')->orWhere('paint_qc_status_id',                '!=', 2);
            });
            $query->where(function($q){
                $q->whereNull('delivery_qc_status_id')->orWhere('delivery_qc_status_id',             '!=', 2);
            });
            $query->where(function($q){
                $q->whereNull('return_qc_status_id')->orWhere('return_qc_status_id',               '!=', 2);
            });
            $query->whereHas('mark.building.zone.job',function(Builder $builder) use($jobId){
                $builder->where('id',$jobId);
            });
        }])->get();

        return view('production::index',compact('pageTitle','jobs','statuses','colors'));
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
