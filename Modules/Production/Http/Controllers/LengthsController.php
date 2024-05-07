<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Production\Entities\Length;
use Modules\Production\Http\Requests\LengthRequest;
use Modules\Production\Http\Requests\UpdateLengthRequest;
use Yajra\DataTables\Facades\DataTables;

class LengthsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse Renderable
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Lengths', 'Read') && !Auth::user()->hasPermission('Lengths', 'Create')) {
            abort(403);
        }
        $pageTitle= __('production::production.all_lengths');
        $lengths= Length::with(['user'])->select('lengths.*');
        if($request->ajax()){
            return DataTables::of($lengths)
                ->addColumn('options',function ($row){
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_length_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' . '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('length.delete', ['id' => $row->id]) . '" >'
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
        return view('production::lengths.index',compact('pageTitle','lengths'));
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(LengthRequest $request)
    {
        if (!Auth::user()->hasPermission('Lengths', 'Create')) {
            abort(403);
        }
        $validatedData= $request->validated();
        try {
            $length= Length::create([
                'value'=> $validatedData['value'],
                'created_by'=> auth()->user()->id,
            ]);
            if ($length) {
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
        }             catch (\Throwable $e){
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
     * @return Renderable
     */
    public function edit(Request $request)
    {
        if (!Auth::user()->hasPermission('Lengths', 'Update')) {
            abort(403);
        }
        $length_id= Length::find($request->id);
        return response()->json($length_id);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(UpdateLengthRequest $request)
    {
        if (!Auth::user()->hasPermission('Lengths', 'Update')) {
            abort(403);
        }
        $length= Length::find($request->length_id);
        $validatedData= $request->validated();
        $length->value = $validatedData['value'] ?? $length->value;
        $length->updated_by = auth()->user()->id;
        try {
            if ($length->save()) {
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
                'errors' => [__('production::production.unexpected error occured, kindly contact system admin')],
                'message' => __('production::production.unexpected error occured, kindly contact system admin'),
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
        if (!Auth::user()->hasPermission('Lengths', 'Delete')) {
            abort(403);
        }
        $length= Length::find($request->id);
        try {
            if ($length->delete()) {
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
