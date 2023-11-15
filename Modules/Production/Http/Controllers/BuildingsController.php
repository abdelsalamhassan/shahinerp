<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\Zone;
use Modules\Strumis\Entities\Contract;
use Modules\Production\Http\Requests\BuildingRequest;
use Modules\Production\Http\Requests\JobRequest;
use Yajra\DataTables\Facades\DataTables;

class BuildingsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Buildings', 'Read') && !Auth::user()->hasPermission('Buildings', 'Create')) {
            abort(403);
        }
        $pageTitle = __('production::production.All Buildings');
        $buildings = Building::with('user' ,'zone.job.contract');
        $jobs      = Job::latest()->get();
        $lang      = app()->getLocale();
        $isSystemAdmin = Auth::user()->isSystemAdmin();
        if($isSystemAdmin){
            $buildings->withTrashed();
        }
        if(request()->ajax()){
            return DataTables::of($buildings)
                ->addColumn('tbl_options' , function ($building){
                    if ($building->trashed()) {
                        return '
                        <form class="inline-block frm_restore_item" method="post" action="'.route('building.restore', $building->id).'" >'
                            . csrf_field()
                            . method_field('put') . '
                            <button type="button"  class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_restore_item" title="Restore Record">
                             <i class="fa fa-refresh"></i>
                            </button>
                        </form>';
                    } else {
                        return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_building_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('building.destroy',['id' =>  $building->id]).'" >'
                            .csrf_field()
                            .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteBuilding">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                            ;
                    }
                })
                ->setRowClass(function ($building) {
                    return $building->trashed()? 'trashed' : '';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
            }
        return view('production::buildings.index',compact('pageTitle', 'buildings' , 'jobs' , 'lang' ));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(BuildingRequest $request)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Create')) {
            abort(403);
        }

        $exists = Building::withTrashed()->where([
            ['zone_id',$request->zone_id],
            ['name',$request->name]
        ])->first();

        if($exists){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => $exists->trashed()?__('production::production.cannot re add a removed Building, kindly contact system admin'):__('production::production.you already added this Building before'),
            ],500);
        }
        $building = Building::create([
            'name'           => $request->name ,
            //'job_id'         => $request->job_id,
            'zone_id'        => $request->zone_id,
            'created_by'     => Auth::id()
        ]);
        try{
            if($building){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.Record has been added successfully'),
                ],200);

            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الاضافه'],
                    'message'   => __('production::production.Adding has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.Adding has been failed'),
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
        if (!Auth::user()->hasPermission('Buildings', 'Update')) {
            abort(403);
        }
        $building=Building::findOrFail($request->id) ;
        $building->load('zone.job.zones');
        //dd($building);
        $pageTitle  = "Edit Building";
        $jobs       = Job::latest()->get();
        $zones      = $building->zone->job->zones;
        return response()->json($building);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(BuildingRequest $request)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Update')) {
            abort(403);
        }
        $exists = Building::where([
            ['zone_id',$request->zone_id],
            ['name',$request->name]
        ])->first();

        if($exists){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Building already exists',
            ],500);
        }
        $building=Building::findOrFail($request->id);
        $building->name = $request->name;
        $building->zone_id = $request->zone_id;
        $building->updated_by= auth()->user()->id;
        try{
            if($building->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.Record has been updated successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية التعديل'],
                    'message'   => __('production::production.Updating has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.Updating has been failed'),
            ],500);
        }


    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Request $request)
    {
        if (!Auth::user()->hasPermission('Buildings', 'Delete')) {
            abort(403);
        }
        $building=Building::find($request->id);
        if(!$building){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('production::production.This Record Not Found'),
            ],404);
        }

        $pieceMarks = $building->pieceMarks;
        if(count($pieceMarks)){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => "Cannot delete Job with existing zones",
            ],500);
        }
        try{
            if($building->delete()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   =>  __('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   => __('production::production.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => __('production::production.The deletion has been failed'),
            ],500);
        }

    }

    public function getBuildingsByZone(Request $request){
        /*if (!Auth::user()->hasPermission('Buildings', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'id'=>'required|integer|exists:zones'
        ]);
        $buildings      = Zone::find($request->id)->buildings;
        $revisions  = Piece::whereHas('mark.building',function($q)use($request){
            $q->where('zone_id',$request->id);
        })->orderBy('revision','asc')->distinct('revision')->pluck('revision')->toArray();
        return response()->json(compact('buildings','revisions'));

//        return Zone::find($request->id)->buildings;
    }

    public function restore(Request $request,$id)
    {
        if (!Auth::user()->isSystemAdmin()) {
            abort(403);
        }
        $building = Building::onlyTrashed()->find($id);
        if (!$building) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => __('Deleted job not found'),
            ],500);
        }
        try {
            if ($building->restore()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __(' Deleted job has been restored successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => [],
                    'message'   => __('Failed to restore deleted job'),
                ],400);
            }
        }catch (\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occurred, kindly contact system admin'],
            ],500);
        }
    }
}
