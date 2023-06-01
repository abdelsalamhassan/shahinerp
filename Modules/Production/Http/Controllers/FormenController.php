<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Management\Entities\Area;
use Modules\Management\Entities\Foreman;
use Modules\Management\Entities\User;
use Modules\Production\Http\Requests\FormanRequest;
use Modules\Production\Http\Requests\UpdateFormanRequest;
use Yajra\DataTables\Facades\DataTables;

class FormenController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Read') && !Auth::user()->hasPermission('Foremen', 'Create')) {
            abort(403);
        }

        $pageTitle= __('production::production.all_foremen');
        $users= User::where('is_active',true)->latest()->get();
        $areas= Area::all();
        $foremen= Foreman::with('area','user','creator');

        if($request->ajax()){
            return DataTables::of($foremen)
                ->addColumn('options',function ($row){
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_foreman_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' . '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('foreman.delete', ['id' => $row->id]) . '" >'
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
        return view('production::foremen.index',compact('users','areas','foremen','pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(FormanRequest $request)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Create')) {
            abort(403);
        }
        $duplicate= Foreman::where([
            ['user_id',$request->user_id]
            ])->first();
        if($duplicate)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
               // 'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('you already added this Foreman before'),
            ],500);
        }

        try {
        $foreman= Foreman::create([
            'area_id'=> request('area_id'),
            'user_id'=> request('user_id'),
            'created_by'=> auth()->user()->id
        ]);
        if ($foreman) {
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
       // 'errors'    => ['Unexpected error occured, kindly contact system admin'],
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
        if (!Auth::user()->hasPermission('Foremen', 'Update')) {
            abort(403);
        }
        //$users= User::where('is_active',true)->latest()->get();
        $foreman= Foreman::with('area','user','creator')->find($request->id);
        return response()->json($foreman);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(UpdateFormanRequest $request)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Update')) {
            abort(403);
        }

        $foreman= Foreman::find($request->foreman_id);

        if($foreman->area_id == $request->area_id && $foreman->user_id == $request->user_id)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                // 'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('You have no change to be applied to Foreman'),
            ],500);
        }

        $duplicateForeman= Foreman::where('user_id',$request->user_id)->first();
        if($duplicateForeman)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                // 'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('you already added that Foreman before'),
            ],500);
        }
        $foreman->area_id= $request->area_id;
        $foreman->user_id= $request->user_id;
        $foreman->updated_by= auth()->user()->id;
        try {
            if ($foreman->save()) {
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
    public function destroy(Request $request)
    {
        if (!Auth::user()->hasPermission('Foremen', 'Delete')) {
            abort(403);
        }
        $foreman = Foreman::find($request->id);
        if (!$foreman) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                // 'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('Foreman not Found'),
            ],500);
        }
        try {
            if ($foreman->delete()) {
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
}
