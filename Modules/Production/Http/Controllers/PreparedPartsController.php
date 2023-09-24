<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
    public function index()
    {
        if (!Auth::user()->hasPermission('Preparation Parts', 'Read')) {
            abort(403);
        }
        $pageTitle  = __('production::production.Material Preparation');
        $jobs       = Job::all();
        $dataFiles  = [];
        $prepared   = PreparedPart::with('job.contract','profileSize', 'length','grade' , 'user');
        $lang       = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($prepared)
                ->addColumn('tbl_options' , function ($prepare){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_material_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('preparation.delete',['id' =>  $prepare->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteMaterial">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>';
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::prepared.index', compact(['pageTitle', 'jobs','dataFiles','prepared' , 'lang']));
    }

    public function getProjectProfiles(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'id'=>'required|integer|exists:jobs'
        ]);
        $profiles = ProfileSize::whereHas('buildingParts.building.zone.job',function ($q)use($request){
            $q->where('id',$request->id);
        })->get();
        return response()->json(['profiles'=>$profiles]);
    }


    public function getProjectProfileLengths(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'job'   =>'required|integer|exists:jobs,id',
            'prof'  =>'required|integer|exists:profile_sizes,id'
        ]);
        $lengths = Length::whereHas(
            'buildingParts.building.zone.job',function ($q)use($request){
                $q->where('id',$request->job);
            })->whereHas(
            'buildingParts.profileSize',function ($q)use($request){
                $q->where('id',$request->prof);
            }
        )->get();
        return response()->json(['lengths'=>$lengths]);
    }

    public function getProjectProfileLengthGrades(Request $request)
    {
        /*if (!Auth::user()->hasPermission('Zones', 'Read')) {
            abort(403);
        }*/
        $request->validate([
            'job'       =>'required|integer|exists:jobs,id',
            'prof'      =>'required|integer|exists:profile_sizes,id',
            'length'    =>'required|integer|exists:lengths,id'
        ]);
        $grades = Grade::whereHas(
            'buildingParts.building.zone.job',function ($q)use($request){
                $q->where('id',$request->job);
            })->whereHas(
            'buildingParts.profileSize',function ($q)use($request){
                $q->where('id',$request->prof);
            }
        )->whereHas(
            'buildingParts.length',function ($q)use($request){
                $q->where('id',$request->length);
            }
        )->get();
        return response()->json(['grades'=>$grades]);
    }


//    public function getBuildingProfiles(Request $request)
//    {
////        if (!Auth::user()->hasPermission('Buildings', 'Read')) {
////            abort(403);
////        }
//        $request->validate([
//            'id'=>'required|integer|exists:buildings'
//        ]);
//        $profiles = ProfileSize::whereHas('buildingParts.building',function ($q)use($request){
//            $q->where('id',$request->id);
//        })->get();
//        return response()->json(['profiles'=>$profiles]);
//    }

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
        $markParts = MarkPart::whereHas('buildingPart',function($q)use($request){
            $q->where([
                ['profile_size_id',$request->profile_size_id],
                ['length_id',$request->length_id],
                ['grade_id',$request->grade_id]
            ]);
        })->whereHas('buildingPart.building.zone.job',function ($q)use($request){
            $q->where('id',$request->job_id);
        })->with(['mark'=>function($q){
            $q->withCount('pieces');
        }])->get();
        $partCount = $markParts->sum(function($markPart){
            return $markPart->quantity*$markPart->mark->pieces_count;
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
            'job_id'            => $request->job_id,
            'profile_size_id'   => $request->profile_size_id,
            'length_id'         => $request->length_id,
            'grade_id'          => $request->grade_id
        ])->sum('quantity');

        if(($preparedCount+$request->quantity) > $partCount){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Total Entered Quantity Is More Than Job Requirements',
            ],500);
        }

        $prepared = PreparedPart::create([
            'job_id'            => $request->job_id,
            'profile_size_id'   => $request->profile_size_id,
            'length_id'         => $request->length_id,
            'grade_id'          => $request->grade_id,
            'quantity'          => $request->quantity,
            'remaining'         => $request->quantity,
            'created_by'        => Auth::id()
        ]);
        try{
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
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('production::show');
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
       $part->load('job','profileSize' , 'grade' , 'length' , 'job.contract');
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
        $part = PreparedPart::findOrFail($request->id);
        if($part->quantity != $part->remaining){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   => __('production::production.You can not edit and update and delete this record'),
            ],500);
        }
        $part->job_id          = $request->job_id;
        $part->profile_size_id = $request->profile_size_id;
        $part->length_id       = $request->length_id;
        $part->grade_id        = $request->grade_id;
        $part->quantity        = $request->quantity;
        $part->remaining       = $request->quantity;
        $part->updated_by      = Auth::id();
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
        $part->load('job','profileSize' , 'grade' , 'length' , 'job.contract');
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
}
