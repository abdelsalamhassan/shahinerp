<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Zone;
use Modules\Strumis\Entities\Contract;
use Modules\Production\Http\Requests\BuildingRequest;
use Modules\Production\Http\Requests\JobRequest;
use Yajra\DataTables\Facades\DataTables;

class BuildingsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Buildings', 'Read') && !Auth::user()->hasPermission('Buildings', 'Create')) {
            abort(403);
        }
        $pageTitle = __('production::production.All Buildings');
        //$buildings = Building::with('zone.job.contract','user' ,'zone.job.contract.Name')->get();
        $buildings = Building::with('zone','user' ,'zone.job.contract')->get();
        $zones     = Job::latest()->first()->zones??[];
        $jobs      = Job::latest()->get();
        if(request()->ajax()){
            return DataTables::of($buildings)
                ->addColumn('tbl_options' , function ($building){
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
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
            }
        return view('production::buildings.index',compact('pageTitle', 'buildings' , 'zones', 'jobs' ));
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
        // $request->validate([
        //     'name'       => 'required|string' ,
        //     'zone_id'    => 'required|integer|exists:zones,id'
        // ]);

        $exists = Building::where([
            ['zone_id',$request->zone_id],
            ['name',$request->name]
        ])->first();

        if($exists){
            //return back()->withErrors(['error'=>'Building already exists']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Building already exists',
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
                //return back()->withErrors(['error'=>'Failed to insert New building']);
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
        

       // return back()->with(['success_msg'=>'Building has been added successfully']);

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
       // return view('production::buildings.edit',compact('building','pageTitle','zones','jobs'));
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
        // $request->validate([
        //     'name'       => 'required|string' ,
        //     'zone_id'    => 'required|integer|exists:zones,id'
        // ]);
        $exists = Building::where([
            ['zone_id',$request->zone_id],
            ['name',$request->name]
        ])->first();

        if($exists){
            //return back()->withErrors(['error'=>'Building already exists']);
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
                //return redirect(route('buildings.index'))->with(['success_msg'=>"Building dataa has been updated"]);
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   => __('production::production.Record has been updated successfully'),
                ],200);
            }else{
                //return back()->withErrors(['error'=>"Failed to update building data"]);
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
        $building=Building::findOrFail($request->id);

        $pieceMarks = $building->pieceMarks;
        if(count($pieceMarks)){
            //return back()->withErrors(['Error'=>"Cannot Delete Building With Existsing Pieces"]);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   => "Cannot delete Job with existing zones",
            ],500);
        }
        try{
            if($building->delete()){
                //return back()->with(['success_msg'=>"Building has been deleted succe"]);
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('production::production.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.The deletion has been failed'),
            ],500);
        }
       
    }


    public function getBuildingsByZone(Request $request){
        if (!Auth::user()->hasPermission('Buildings', 'Read')) {
            abort(403);
        }
        $request->validate([
            'id'=>'required|integer|exists:zones'
        ]);

        return Zone::find($request->id)->buildings;
    }
}