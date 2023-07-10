<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\Grade;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Http\Requests\PreparedPartsRequest;
use Yajra\DataTables\Facades\DataTables;

class BuildingPartController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Building Parts', 'Read')) {
        abort(403);
    }
        $pageTitle    = __('Parts');
        $jobs         = Job::all();
        $parts        = BuildingPart::with('building','profileSize', 'length','grade' , 'user');
        $profileSizes = ProfileSize::all();
        $lengths      = Length::all();
        $grades       = Grade::all();
        $lang       = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($parts)
                ->addColumn('tbl_options' , function ($part){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_part_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('parts.destroy',['partID' =>  $part->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deletePart">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'

                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::parts.index', compact(['pageTitle', 'jobs' ,'lang', 'parts','profileSizes','lengths','grades']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('Building Parts', 'Create')) {
            abort(403);
        }
       $request->validate([
           'building_id' => [
               'required',
               'integer',
               'exists:buildings,id',
               ],
           'profile_size_id' => ['required', 'integer', 'exists:profile_sizes,id'],
           'length_id' => ['required', 'integer', 'exists:lengths,id',],
           'grade_id' => ['required', 'integer', 'exists:grades,id'],
           'name' => ['required', 'string'/*,'unique'*/],  // Need More Validation
           'weight' => ['required']

       ]);
        $part = BuildingPart::whereHas('building',function ($q)use($request){
            $q->where('id',$request->building_id);
        })->where(function ($q)use($request){
            $q->where([
                ['profile_size_id',$request->profile_size_id],
                ['length_id',$request->length_id],
                ['grade_id',$request->grade_id]
            ])->orWhere('name',$request->name);
        })->first();

        if($part){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'A part with same name or specifications already exists',
            ],500);
        }

        $part = BuildingPart::create([
            'building_id'     => $request->building_id,
            'profile_size_id' => $request->profile_size_id,
            'length_id'       => $request->length_id,
            'grade_id'        => $request->grade_id,
            'name'            => $request->name,
            'weight'          => $request->weight,
            'created_by'      => Auth::id()
        ]);
        try{
            if($part){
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
                'errors'    => ['Unexpected error occurred, kindly contact system admin'],
                'message'   => __('Failed Adding New Part'),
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
    public function edit($id)
    {
        dd('Not Yet');
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        dd('Not Yet');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        dd('Not Yet');
    }
}
