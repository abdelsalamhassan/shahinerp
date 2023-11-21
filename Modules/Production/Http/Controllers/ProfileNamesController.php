<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Http\Requests\ProfileNameRequest;
use Modules\Production\Http\Requests\UpdateProfileNameRequest;
use Yajra\DataTables\Facades\DataTables;

class ProfileNamesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index(Request $request)
    {

        if (!Auth::user()->hasPermission('Profile Name', 'Read') && !Auth::user()->hasPermission('Profile Name', 'Create')) {
            abort(403);
        }

        $pageTitle= __('production::production.profile_name');
        $profileNames= ProfileName::with(['user'])->select('profile_names.*');
        if($request->ajax()){
            return DataTables::of($profileNames)
                ->addColumn('options',function ($row){
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_profileName_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' . '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('profileName.delete', ['id' => $row->id]) . '" >'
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
        return view('production::profileNames.index',compact('pageTitle','profileNames'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(ProfileNameRequest $request)
    {

        if (!Auth::user()->hasPermission('Profile Name', 'Create')) {
            abort(403);
        }

        try {
        $profileName = ProfileName::create([
            'name' =>$request->name,
            'created_by' => auth()->user()->id
        ]);

        if ($profileName) {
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
            'errors' => [__('production::production.unexpected error occured, kindly contact system admin')],
            'message' => __('production::production.unexpected error occured, kindly contact system admin'),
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
        if (!Auth::user()->hasPermission('Profile Name', 'Update')) {
            abort(403);
        }
        $profileName_id= ProfileName::find($request->id);
        return response()->json($profileName_id);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */


    public function update(UpdateProfileNameRequest $request)
    {

        if (!Auth::user()->hasPermission('Profile Name', 'Update')) {
            abort(403);
        }

        $profileName = ProfileName::find($request->profileName_id);
        if ($profileName->name == $request->name) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors' => [__('production::production.unexpected error occured, kindly contact system admin')],
                'message' => __('production::production.unexpected error occured, kindly contact system admin'),
            ],500);
        }

        $duplicProfileName = ProfileName::where('name', $request->name)->first();

        if ($duplicProfileName) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('production::production.You already added this ProfileName before'),
            ],500);
        }

        $profileName->name = $request->name;
        $profileName->updated_by = auth()->user()->id;
        try {
            if ($profileName->save()) {
                    return response()->json([
                        'success' => true,
                        'status' => 200,
                        'errors' => [],
                        'message' => __('production::production.updated_successfully'),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'status' => 500,
                        'errors' => ['فشلت عملية التعديل'],
                        'message' => __('production::production.update_failed'),
                    ], 500);
                }
            }
        catch
            (\Throwable $e){
                Log::error($e->getMessage());
                return response()->json([
                    'success' => false,
                    'status' => 500,
                    'errors' => [__('production::production.unexpected error occured, kindly contact system admin')],
                    'message' => __('production::production.unexpected error occured, kindly contact system admin'),
                ], 500);
            }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(Request $request)
    {

        if (!Auth::user()->hasPermission('Profile Name', 'Delete')) {
            abort(403);
        }
        $profileName= ProfileName::find($request->id);
        if (!$profileName) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   => __('production::production.ProfileName not Found'),
            ],500);
        }
        try {
            if ($profileName->delete()) {
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.deleted_successfully'),
                ],200);
            } else {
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
}
