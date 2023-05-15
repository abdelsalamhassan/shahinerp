<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\Zone;
use Modules\Production\Http\Requests\UpdateZoneRequest;
use Modules\Production\Http\Requests\ZoneRequest;
use Yajra\DataTables\Facades\DataTables;

class ZonesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        /*
        if (!Auth::user()->hasPermission('Zones', 'Read') && !Auth::user()->hasPermission('Zones', 'Create')) {
            abort(403);
        }
        */
        $pageTitle= __('production::production.all_zones');
        $jobs  = Job::with('contract.customer')->latest()->get();
        $zones = Zone::with('user','buildings','job.contract.customer');
        if($request->ajax()){
            return DataTables::of($zones)
                ->addColumn('options',function ($row){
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
        /*
        if (!Auth::user()->hasPermission('Zones', 'Create')) {
            abort(403);
        }
        */
        $duplicate = Zone::where([
            ['job_id', $request->job_id],
            ['name', $request->name]])->first();

       if($duplicate){
            return back()->withErrors(['error'=>'You already added this zone before, for this Job.']);
        }
        try {
        $zone = Zone::create([
            'job_id' => request('job_id'),
            'name' =>request('name'),
            'created_by' => auth()->user()->id
        ]);

        if ($zone) {
            //return back()->with(['success_msg' => 'Zone has been created successfully']);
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
       // return back()->withErrors(['msg' => 'Failed to create Zone']);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Request $request)
    {
        /*
        if (!Auth::user()->hasPermission('Zones', 'Update')) {
            abort(403);
        }
        */
        $pageTitle = "Edit Zone";
        $jobs  = Job::with('contract.customer')->latest()->get();
        $zone_id = Zone::findOrFail($request->id);
        if($request->ajax()) {
            return response()->json($zone_id);
        }
        return view('production::zones.edit',compact('zone_id','pageTitle','jobs'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(UpdateZoneRequest $request)
    {
        /*
        if (!Auth::user()->hasPermission('Zones', 'Update')) {
            abort(403);
        }
        */
        $zone= Zone::find($request->zone_id);
        if($zone->job_id == $request->job_id && $zone->name == $request->name){
            return back()->withErrors(['error'=>'You have no changes to be applied to zone']);
        }

        $duplicateZone = Zone::where('job_id', $request->job_id)->where('name', $request->name)->first();

        if($duplicateZone){
            return back()->withErrors(['error'=> 'You already added this zone before.']);
        }

        $zone->job_id = $request->job_id;
        $zone->name= $request->name;
        $zone->updated_by= auth()->user()->id;
        try {
            if ($zone->save()) {
                //return redirect(route('zones.index'))->with(['success_msg' => "Zone has been updated"]);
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
    public function delete(Zone $id)
    {
        /*
        if (!Auth::user()->hasPermission('Zones', 'Delete')) {
            abort(403);
        }
        */
        //$zone= Zone::findOrFail($id);
        $buildings = $id->buildings;
        if(count($buildings)){
            return back()->withErrors(['error'=>"Cannot delete Zone with existing buildings"]);
        }
         try {
                if ($id->delete()) {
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
                    'errors'    => ['Unexpected error occured, kindly contact system admin'],
                    'message'   => __('production::production.delete_failed'),
                ],500);
            }
        }

    public function getZonesByJob(Request $request){
        /*
        if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }
        */
        $request->validate([
            'id'=>'required|integer|exists:jobs'
        ]);
        //return Job::find($request->id)->zones;

        $zone = Job::findOrFail($request->id)->zones;
            return response()->json($zone);
    }
}
