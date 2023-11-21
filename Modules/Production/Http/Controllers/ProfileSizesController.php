<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Http\Requests\ProfileSizeRequest;
use Yajra\DataTables\Facades\DataTables;

class ProfileSizesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Read') && !Auth::user()->hasPermission('Profile Size', 'Create')) {
            abort(403);
        }
        $pageTitle     = __('production::production.All Profile Size');
        $profileSizes  = ProfileSize::latest()->with('user')->get();
        $lang          = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($profileSizes)
                ->addColumn('tbl_options' , function ($profileSize){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_profileSize_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('profileSizes.delete',['id' =>  $profileSize->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteProfileSize">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
                }
        return view('production::profileSizes.index',compact('pageTitle','profileSizes' , 'lang'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(ProfileSizeRequest $request)
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Create')) {
            abort(403);
        }
        try{
            $profileSize = ProfileSize::create([
                'name'       =>$request->name,
                'created_by' => auth()->user()->id
            ]);
    
            if ($profileSize) {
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
                'errors'    => __('production::production.unexpected error occured, kindly contact system admin'),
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
        if (!Auth::user()->hasPermission('Profile Size', 'Update')) {
            abort(403);
        }
        $pageTitle = __('production::production.Profile Size');
        $profileSize = profileSize::findOrFail($request->id);
        return response()->json($profileSize);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(ProfileSizeRequest $request)
    {
        if (!Auth::user()->hasPermission('Profile Size', 'Update')) {
            abort(403);
        }
        $profileSize= ProfileSize::find($request->id);
        if(!$profileSize){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('production::production.This Record Not Found'),
            ],404);
        }
        if($profileSize->name == $request->name){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية التعديل'],
                'message'   => __('production::production.You already added this ProfileSize before'),
            ],500);
        }

        $profileSize->name= $request->name;
        $profileSize->updated_by= auth()->user()->id;
        try{
             if($profileSize->save()){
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
        if (!Auth::user()->hasPermission('Profile Size', 'Delete')) {
            abort(403);
        }
        $profileSize= ProfileSize::find($request->id);
        if(!$profileSize){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('production::production.This Record Not Found'),
            ],404);
        }
        try{
            if($profileSize->delete())
           {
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
}