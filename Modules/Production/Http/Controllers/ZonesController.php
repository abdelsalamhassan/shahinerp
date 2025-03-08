<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Zone;
use Modules\Production\Http\Requests\UpdateZoneRequest;
use Modules\Production\Http\Requests\ZoneRequest;
use Modules\Production\Http\Requests\ZonesByJobRequest;
use Yajra\DataTables\Facades\DataTables;

class ZonesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Zones', 'Read') && !Auth::user()->hasPermission('Zones', 'Create')) {
            abort(403);
        }
        $pageTitle= __('production::production.all_zones');
        $jobs  = Job::all();
        $zones = Zone::with('user','buildings','job.contract.customer');
        $isSystemAdmin = Auth::user()->isSystemAdmin();
        if($isSystemAdmin){
            $zones->withTrashed();
        }
        $zones->select('zones.*');
        if($request->ajax()){
            return DataTables::of($zones)
                ->addColumn('options',function ($row){
                    if ($row->trashed()) {
                        return '
                        <form class="inline-block frm_restore_item" method="post" action="'.route('zone.restore', $row->id).'" >'
                            . csrf_field()
                            . method_field('put') . '
                            <button type="button"  class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_restore_item" title="Restore Record">
                             <i class="fa fa-refresh"></i>
                            </button>
                        </form>';
                    } else {
                        return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_zone_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' . '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('zone.delete', ['id' => $row->id]) . '" >'
                            . csrf_field()
                            . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>';
                    }
                })
                ->setRowClass(function ($job) {
                    return $job->trashed()? 'trashed' : '';
                })
                ->rawColumns(['options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::zones.index',compact('pageTitle','zones','jobs'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(ZoneRequest $request)
    {

        if (!Auth::user()->hasPermission('Zones', 'Create')) {
            abort(403);
        }

        $duplicate = Zone::withTrashed()->where([
            ['job_id', $request->job_id],
            ['name', $request->name]])->first();

       if($duplicate){
           return response()->json([
               'success'   => false,
               'status'    => 500,
               'message'   =>  $duplicate->trashed()?__('production::production.cannot re add a removed zone, kindly contact system admin'):__('production::production.you already added this zone before, for this ScsJob'),
           ],500);
        }
        try {
        $zone = Zone::create([
            'job_id' => request('job_id'),
            'name' =>request('name'),
            'created_by' => auth()->user()->id
        ]);

        if ($zone) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.added_successfully'),
                ],200);
            } else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('production::production.add_failed'),
                ],500);
            }
        }catch (\Throwable $e){
        Log::error($e->getMessage());
        return response()->json([
            'success'   => false,
            'status'    => 500,
            'errors'    => ['Unexpected error occured, kindly contact system admin'],
            'message'   => __('production::production.add_failed'),
        ],500);
    }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Request $request)
    {

        if (!Auth::user()->hasPermission('Zones', 'Update')) {
            abort(403);
        }

        $zone_id = Zone::with('job.contract.customer','buildings')->find($request->id);
            return response()->json($zone_id);

    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(UpdateZoneRequest $request)
    {

        if (!Auth::user()->hasPermission('Zones', 'Update')) {
            abort(403);
        }

        $zone= Zone::find($request->zone_id);
        if($zone->job_id == $request->job_id && $zone->name == $request->name){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   =>  __('production::production.you have no changes to be applied to zone'),
            ],500);

        }

        $duplicateZone = Zone::where('job_id', $request->job_id)->where('name', $request->name)->first();

        if($duplicateZone){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   =>  __('production::production.you already added this zone before.'),
            ],500);
        }

        $zone->job_id = $request->job_id;
        $zone->name= $request->name;
        $zone->updated_by= auth()->user()->id;
        try {
            if ($zone->save()) {
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   => __('production::production.updated_successfully'),
                    ],200);
                }else {
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية التعديل'],
                        'message'   =>  __('production::production.update_failed'),
                    ],500);
                }
            }catch (\Throwable $e){
                Log::error($e->getMessage());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['Unexpected error occured, kindly contact system admin'],
                    'message'   => __('production::production.update_failed'),
                ],500);
            }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function delete(Request $request)
    {

        if (!Auth::user()->hasPermission('Zones', 'Delete')) {
            abort(403);
        }
        $zone= Zone::find($request->id);
        if (!$zone) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => __('production::production.zone not Found'),
            ],500);
        }
        $buildings = $zone->buildings;
        if(count($buildings)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => __('production::production.can not delete Zone with existing buildings'),
            ],500);
        }
         try {
                if($zone->delete()) {
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   =>  __('production::production.deleted_successfully'),
                    ],200);
                }else {
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الحذف'],
                        'message'   => __('production::production.delete_failed'),
                    ],500);
                }
            }catch (\Throwable $e){
                Log::error($e->getMessage());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [__('production::production.unexpected error occured, kindly contact system admin')],
                    'message'    => __('production::production.unexpected error occured, kindly contact system admin'),
                ],500);
            }
        }

    public function getZonesByJob(ZonesByJobRequest $request){

        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $zones      = Job::find($request->id)->zones;
        $revisions  = Piece::whereHas('mark.building.zone',function($q)use($request){
            $q->where('job_id',$request->id);
        })->orderBy('revision','asc')->distinct('revision')->pluck('revision')->toArray();
        return response()->json(compact('zones','revisions'));
    }


    public function getZonesByContract(Request $request){

        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/

        $request->validate([
            'id'=>'required|integer|exists:contract,ContractID'
        ]);
        $job        = Job::with('zones')->where('project_id',$request->id)->first();
        $zones      = $job?$job->zones:[];
        return response()->json(compact('zones'));
    }

    public function restore(Request $request,$id)
    {
        if (!Auth::user()->isSystemAdmin()) {
            abort(403);
        }
        $zone = Zone::onlyTrashed()->find($id);
        if (!$zone) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('production::production.deleted zone not found'),
            ],500);
        }
        try {
            if ($zone->restore()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.deleted zone has been restored successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('production::production.failed to restore deleted zone'),
                ],400);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors' => [__('production::production.unexpected error occured, kindly contact system admin')],
                'message' => __('production::production.unexpected error occured, kindly contact system admin'),
            ],500);
        }
    }
}
