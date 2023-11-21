<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Grade;
use Modules\Production\Http\Requests\GradeRequest;
use Yajra\DataTables\Facades\DataTables;
class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Grade', 'Read') && !Auth::user()->hasPermission('Grade', 'Create')) {
            abort(403);
        }
        $pageTitle = __('production::production.All Grades');
        $grades = Grade::with('user')->select('grades.*');
        $lang      = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($grades)
                ->addColumn('tbl_options' , function ($grade){
                    return'
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_grade_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              '.'
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="'.route('grade.destroy',['id' =>  $grade->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteGrade">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->rawColumns(['tbl_options'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::grade.index' , compact('pageTitle' , 'lang'));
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
     * @return Renderable
     */
    public function store(GradeRequest $request)
    {
        if (!Auth::user()->hasPermission('Grade', 'Create')) {
            abort(403);
        }
       try{
        $grade = Grade::create([
            'name'       => $request->name ,
            'created_by' => Auth::id()
             ]);
             if($grade){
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
        if (!Auth::user()->hasPermission('Grade', 'Update')) {
            abort(403);
        }
        $grade = Grade::find($request->id);
        if(!$grade){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('production::production.This Record Not Found'),
            ],404);
        }
        return response()->json($grade);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(GradeRequest $request)
    {
        if (!Auth::user()->hasPermission('Grade', 'Update')) {
            abort(403);
        }
        $grade = Grade::find($request->id);
        if(!$grade){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('production::production.This Record Not Found'),
            ],404);
        }
        $grade->name       = $request->name;
        $grade->updated_by = Auth::id();
        try{
            if($grade->save()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Record has been updated successfully'),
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
     * @return Renderable
     */
    public function destroy(Request $request)
    {
        if (!Auth::user()->hasPermission('Grade', 'Delete')) {
            abort(403);
        }
        $grade = Grade::find($request->id);
        if(!$grade){
            return response()->json([
                'success'   => false,
                'status'    => 404,
                'message'   => __('production::production.This Record Not Found'),
            ],404);
        }
        try{
            if($grade->delete()){
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'message'   =>  __('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'message'   =>  __('production::production.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'message'   =>  __('production::production.The deletion has been failed'),
            ],500);
        }
    }
}
