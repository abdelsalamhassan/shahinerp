<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\Grade;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\MarkPart;
use Modules\Production\Entities\PreparedPart;
use Modules\Production\Entities\ProfileSize;
use Modules\Strumis\Entities\Contract;
use Modules\Production\Http\Requests\PreparedPartsRequest;
use Yajra\DataTables\Facades\DataTables;

class PreparedPartsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if (!Auth::user() || !Auth::user()->hasPermission('Preparation Parts', 'Read')) {
            abort(403);
        }
        $pageTitle  = __('production::production.Material Preparation');
        $jobs = Job::with('zones.buildings', 'contract')->latest()->get();
        $dataFiles  = [];
        $prepared = PreparedPart::with('job.contract', 'buildingPart.building', 'buildingPart.building.zone', 'buildingPart.profileSize', 'buildingPart.length', 'buildingPart.grade', 'user');

        if($request->part_id){
            $prepared->where('part_id',$request->part_id);
        }else if($request->building_id){
            $prepared->whereHas('buildingPart',function ($q)use($request){
               $q->where('building_id',$request->building_id);
            });
        }else if($request->zone_id){
            $prepared->whereHas('buildingPart.building',function ($q)use($request){
                $q->where('zone_id',$request->zone_id);
            });
        }else if($request->job_id){
            $prepared->whereHas('buildingPart.building.zone',function ($q)use($request){
                $q->where('job_id',$request->job_id);
            });
        }
        $prepared->select('prepared_parts.*');
        $lang = app()->getLocale();

        if (request()->ajax()) {
            return DataTables::of($prepared)
                ->addColumn('tbl_options', function ($prepare) {
                    return '
                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_material_btn">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <form class="inline-block frm_del_vClassification" method="post" action="' . route('preparation.delete', ['id' => $prepare->id]) . '">
                        ' . csrf_field() . '
                        ' . method_field('delete') . '
                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }

        return view('production::prepared.index', compact('pageTitle', 'jobs', 'dataFiles', 'prepared', 'lang', 'jobs'));
    }

    public function preparedSummary(Request $request)
    {
        if (!Auth::user() || !Auth::user()->hasPermission('Preparation Parts', 'Read')) {
            abort(403);
        }
        if ($request->ajax()) {
            $building_parts = BuildingPart::with(['building.zone.job.contract','profileSize', 'length', 'grade','partMarks.mark'=>function($q){
                $q->withCount('pieces');
            },'preparedParts'=>function($q){
                $q->groupBy('part_id')->select('part_id', 'job_id', DB::raw('SUM(quantity) as total_quantity'));
            }]);

            if($request->part_id){
                $building_parts->where('building_parts.id',$request->part_id);
            }else if($request->building_id){
                $building_parts->where('building_id',$request->building_id);
            }else if($request->zone_id){
                $building_parts->whereHas('building',function ($q)use($request){
                    $q->where('zone_id',$request->zone_id);
                });
            }else if($request->job_id){
                $building_parts->whereHas('building.zone',function ($q)use($request){
                    $q->where('job_id',$request->job_id);
                });
            }
            $building_parts->select('building_parts.*');
            return DataTables::of($building_parts)
                ->editColumn('all_project_quantity', function ($part) {
                    return $part->partMarks->sum(function ($partMark) {
                        return $partMark->quantity * $partMark->mark->pieces_count;
                    });
                })
                ->editColumn('prepared_finish_quantity', function ($part) {
                    return $part->preparedParts->first()?->total_quantity??0;
                })
                ->editColumn('remaining', function ($part) {
                    $partCount = $part->partMarks->sum(function ($partMark) {
                        return $partMark->quantity * $partMark->mark->pieces_count;
                    });
                    return $partCount - ($part->preparedParts->first()?->total_quantity??0);
                })
                ->addColumn('tbl_options', function () {
                    return '
                       <button class="btn btn-success btn-icon-anim btn-square btn-xsm details_material_btn">
                           <i class="fa-spin fa fa-info-circle "></i>
                        </button>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
    }

    public function getBuildingParts(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'id'=>'required|integer|exists:buildings'
        ]);
        $parts = BuildingPart::where('building_id',$request->id)->get();//->with('profileSize','grade','length')
        return response()->json(['parts'=>$parts]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(PreparedPartsRequest $request)
    {
        if (!Auth::user()->hasPermission('Preparation Parts', 'Create')) {
            abort(403);
        }

        $partCount = $this->getPartCount($request);

        if(!$partCount){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'There are no parts with specified parameter in specified job',
            ],500);
        }

        $preparedCount= PreparedPart::where([
            'part_id'   => $request->part_id
        ])->sum('quantity');

//        dd($partCount,$preparedCount);
        $buildingPart = BuildingPart::with('building.zone')->find($request->part_id);

        if(($preparedCount+$request->quantity) > $partCount){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Total Entered Quantity Is More Than ScsJob Requirements',
            ],500);
        }
        try{
            $prepared = PreparedPart::create([
                'job_id'    => $buildingPart->building->zone->job_id,
                'part_id'   => $request->part_id,
                'quantity'  => $request->quantity,
                'remaining' => $request->quantity,
                'created_by'=> Auth::id()
            ]);
            if($prepared){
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
     * @return Renderable
     */
    public function edit(Request $request)
    {
        if (!Auth::user()->hasPermission('Preparation Parts', 'Update')) {
            abort(403);
        }
        $part = PreparedPart::findOrFail($request->id);
        $part->load('buildingPart.building.zone.job.contract');
        if($part->quantity != $part->remaining){
        return response()->json([
            'success'   => false,
            'status'    => 500,
            'errors'    => ['فشلت عملية التعديل'],
            'message'   => __('production::production.You can not edit and update and delete this record'),
        ],500);
       }else{
        return response()->json($part);
       }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(PreparedPartsRequest $request)
    {
        if (!Auth::user()->hasPermission('Preparation Parts', 'Update')) {
            abort(403);
        }
        $part = PreparedPart::find($request->id);
        if($part->quantity != $part->remaining){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   => __('production::production.You can not edit and update and delete this record'),
            ],500);
        }
        $markParts = MarkPart::whereHas('buildingPart',function($q)use($request){
            $q->where('id',$request->part_id);
        })->with(['mark'=>function($q){
            $q->withCount('pieces');
        }])->get();

        $partCount = $markParts->sum(function($markPart){
            return $markPart->quantity * $markPart->mark->pieces_count;
        });

        if(!$partCount){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'There are no parts with specified parameter in specified job',
            ],500);
        }

        $preparedCount= PreparedPart::where([
            ['part_id','=', $request->part_id],
            ['id','!=', $request->id]
        ])->sum('quantity');

        $buildingPart = BuildingPart::with('building.zone')->find($request->part_id);

        if(($preparedCount+$request->quantity) > $partCount){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Total Entered Quantity Is More Than ScsJob Requirements',
            ],500);
        }
        $part->job_id       = $buildingPart->building->zone->job_id;
        $part->part_id      = $request->part_id;
        $part->quantity     = $request->quantity;
        $part->remaining    = $request->quantity;
        $part->updated_by   = Auth::id();
        if($part->save()){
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
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $request)
    {
        if (!Auth::user()->hasPermission('Preparation Parts', 'Delete')) {
            abort(403);
        }
        $part = PreparedPart::findOrFail($request->id);
        if($part->quantity != $part->remaining){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   => __('production::production.You can not edit and update and delete this record'),
            ],500);
        }
        try{
            if($part->delete()){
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

    /**
     * @param $part
     * @return mixed
     */
    public function getPartCount($part)
    {
        $markParts = MarkPart::whereHas('buildingPart',function($q)use($part){
            $q->where('id',$part->part_id);
        })->has('mark')->with(['mark'=>function($q){
            $q->withCount('pieces');
        }])->get();

        $partCount = $markParts->sum(function ($markPart) {
            return $markPart->quantity * $markPart->mark->pieces_count;
        });
        return $partCount;
    }

    public function getDetailesByPartId(Request $request)
    {
        $markPart = MarkPart::where('part_id' , $request->id)->with('mark')->get();
        return response($markPart);
    }
}
