<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $auth_user =Auth::user()->with('groups')->get();
        if (!Auth::user()->hasPermission('Foremen', 'Read') && !Auth::user()->hasPermission('Foremen', 'Create')) {
            abort(403);
        }

        $pageTitle= __('production::production.all_foremen');
        $users= User::where('is_active',true)->latest()->get();
        $areas= Area::all();
        $foremen= Foreman::with('areas','user','creator');

        $isSystemAdmin = Auth::user()->isSystemAdmin();
        if($isSystemAdmin){
            $foremen->withTrashed();
        }
        $foremen->select('foremen.*');
        if($request->ajax()){
            return DataTables::of($foremen)
                ->filterColumn('areas', function($query, $keyword) {
                    $query->whereHas('areas', function($q)use($keyword){
                        $q->where('ar_name','like',"%{$keyword}%")
                        ->orWhere('en_name','like',"%{$keyword}%");
                    });
                })
                ->addColumn('options',function ($row)use($isSystemAdmin){
                    if($row->trashed()){
                        return '
                        <form class="inline-block frm_restore_item" method="post" action="'.route('foreman.restore', ['id' => $row->id]).'" >'
                            . csrf_field()
                            . method_field('put') . '
                            <button type="button"  class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_restore_item" title="Restore Record">
                             <i class="fa fa-refresh"></i>
                            </button>
                        </form>';
                    }else {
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
                    }
                })->editColumn('areas',function($foreman){
                    return implode(', ',$foreman->areas->pluck('ar_name')->toArray());
                })
                ->setRowClass(function ($foreman) {
                    return $foreman->trashed()? 'trashed' : '';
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
        $duplicate= Foreman::withTrashed()->where([
            ['user_id',$request->user_id]
            ])->first();
        if($duplicate)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => [],
                'message'   => $duplicate->trashed()?__('production::production.Cannot re add a removed foreman kindly contact system admin'):__('production::production.you already added this Foreman before'),
            ],500);
        }

        DB::beginTransaction();
        try {
        $foreman= Foreman::create([
            'user_id'=> request('user_id'),
            'created_by'=> auth()->user()->id
        ]);
        $foreman->areas()->sync($request->area_id);
        DB::commit();
        return response()->json([
            'success'   => true,
            'status'    => 200,
            'errors'    => [],
            'message'   => __('production::production.added_successfully'),
        ],200);
        /*if ($foreman) {
        } else {

        }*/
    }catch (\Throwable $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('production::production.add_failed'),
            ],500);
        /*return response()->json([
        'success'   => false,
        'status'    => 500,
        'errors'    => ['Unexpected error occured, kindly contact system admin'],
        ],500);*/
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
        $foreman= Foreman::with('areas','user','creator')->find($request->id);
        $areas  = $foreman->areas->pluck('id')->toArray();
        $data = compact('foreman','areas');
        return response()->json($data);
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

        $foreman= Foreman::with('areas')->find($request->foreman_id);
        $foreman_areas = $foreman->areas->pluck('id')->toArray();
        $new_areas = $request->area_id;
        $areas_diff = array_merge(array_diff($new_areas,$foreman_areas),array_diff($foreman_areas,$new_areas));
        if($foreman->user_id == $request->user_id  && !count($areas_diff))
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                 'errors'    => [],
                'message'   => __('production::production.You have no change to be applied to Foreman'),
            ],500);
        }

        $duplicateForeman= Foreman::where('user_id',$request->user_id)->where('id','!=',$request->foreman_id)->first();
        if($duplicateForeman)
        {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                 'errors'    => [],
                'message'   => __('production::production.you already added that Foreman before'),
            ],500);
        }
        DB::beginTransaction();
        try {

            $foreman->user_id= $request->user_id;
            $foreman->updated_by= auth()->user()->id;
            $foreman->save();
            if(count($areas_diff)){
                $foreman->areas()->sync($request->area_id);
            }
            DB::commit();

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('production::production.updated_successfully'),
            ],200);
        }catch (\Throwable $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   =>  __('production::production.update_failed'),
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
                 'errors'    => [],
                'message'   => __('production::production.Foreman not Found'),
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
                'errors' => [__('production::production.unexpected error occured, kindly contact system admin')],
                'message' => __('production::production.unexpected error occured, kindly contact system admin'),
            ],500);
        }
    }

    public function restore(Request $request,$id)
    {
        if (!Auth::user()->isSystemAdmin()) {
            abort(403);
        }
        $foreman = Foreman::onlyTrashed()->find($id);
        if (!$foreman) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                 'errors'    => [],
                'message'   => __('production::production.Deleted foreman not found'),
            ],500);
        }
        try {
            if ($foreman->restore()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Deleted foreman has been restored successfully'),
                ],200);
            }else {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('production::production.Failed to restore deleted foreman'),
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

    public function getForemanAreas()
    {
        $foreman = Auth::user()->foreman()->with('areas')->first();
        if((!$foreman) || !count($foreman->areas)){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'errors'    => [__('production::production.User is not a foreman or has no assigned areas')],
                'message'   => __('production::production.User is not a foreman or has no assigned areas'),
            ],404);
        }


        return response()->json([
            'success'   => true,
            'status'    => 200,
            'errors'    => [],
            'message'   =>  '',
            'areas'     => $foreman->areas
        ],200);
    }
}
