<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Http\Requests\PieceMarkRequest;
use Modules\Production\Http\Requests\PieceMarksByBuildingRequest;
use Modules\Production\Http\Requests\UpdatePieceMarkRequest;
use Yajra\DataTables\Facades\DataTables;

class PieceMarksController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse
     */
    public function index(Request $request)
    {

        if (!Auth::user()->hasPermission('Piece Marks', 'Read') && !Auth::user()->hasPermission('Piece Marks', 'Create')) {
            abort(403);
        }

        $pageTitle= __('production::production.all_pieceMarks');
        $buildings     = Building::all();
        $profileNames  = ProfileName::all();
        $profileSizes  = ProfileSize::all();
        $lengths  = Length::all();
        // $pieceMarks = PieceMark::all();
        $pieceMarks = PieceMark::with('profileName','profileSize','user','building','length','parts')->select('piece_marks.*');
        if($request->ajax()){
            return DataTables::of($pieceMarks)
                ->addColumn('options',function ($row){
                    return '
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_pieceMark_btn" >
                              <i class="fa fa-pencil"></i> </button>
                              ' . '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('pieceMark.delete', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>';
                })->editColumn('is_painted',function($mark){
                    return $mark->is_painted?'<i class="fa fa-lg fa-check-circle text-success"></i>':'<i class="fa fa-lg fa-times-circle text-danger"></i>';
                })->editColumn('is_galvanized',function($mark){
                    return $mark->is_galvanized?'<i class="fa fa-lg fa-check-circle text-success"></i>':'<i class="fa fa-lg fa-times-circle text-danger"></i>';
                })->editColumn('is_fitup',function($mark){
                    return $mark->is_fitup?'<i class="fa fa-lg fa-check-circle text-success"></i>':'<i class="fa fa-lg fa-times-circle text-danger"></i>';
                })
                ->rawColumns(['options','is_painted','is_galvanized','is_fitup'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::pieceMarks.index',compact('pageTitle','lengths','pieceMarks','buildings','profileNames','profileSizes'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(PieceMarkRequest $request)
    {

        if (!Auth::user()->hasPermission('Piece Marks', 'Create')) {
            abort(403);
        }

        $piecemark = new PieceMark();
        $piecemark ->building_id       = $request->building_id;
        $piecemark ->profile_name_id   = $request->profile_name_id;
        $piecemark ->profile_size_id   = $request->profile_size_id;
        $piecemark -> name             = $request->name;
        $piecemark -> length_id        = $request->length_id;
        $piecemark -> area             = $request->area;
        $piecemark -> weight           = $request->weight;
        $piecemark -> is_painted       = $request->is_painted;
        $piecemark -> is_galvanized    = $request->is_galvanized;
        $piecemark -> is_fitup         = $request->is_fitup;
        $piecemark -> created_by       = Auth::id();
        try {
            if ($piecemark->save()) {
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
                        'errors'    => ['Unexpected error occured, kindly contact system admin'],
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

        if (!Auth::user()->hasPermission('Piece Marks', 'Update')) {
            abort(403);
        }

        $pieceMark  = PieceMark::with('profileName','profileSize','user','building','length')->find($request->id);
            return response()->json($pieceMark);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(UpdatePieceMarkRequest $request)
    {

        if (!Auth::user()->hasPermission('Piece Marks', 'Update')) {
            abort(403);
        }

        $mark    = PieceMark::find($request->pieceMark_id);
        $mark ->building_id       = $request->building_id;
        $mark ->profile_name_id   = $request->profile_name_id;
        $mark ->profile_size_id   = $request->profile_size_id;
        $mark -> name             = $request->name;
        $mark -> length_id        = $request->length_id;
        $mark -> area             = $request->area;
        $mark -> weight           = $request->weight;
        $mark -> is_painted       = $request->is_painted;
        $mark -> is_galvanized    = $request->is_galvanized;
        $mark -> is_fitup         = $request->is_fitup;
        $mark -> updated_by       = Auth::id();
            try {
                if($mark->save()){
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

        if (!Auth::user()->hasPermission('Piece Marks', 'Delete')) {
            abort(403);
        }
        $pieceMark= PieceMark::find($request->id);

        if (!$pieceMark) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                // 'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('PieceMark not Found'),
            ],500);
        }

       $usedPiece = $pieceMark->pieces;
       if (count($usedPiece) )
       {
           return response()->json([
               'success'   => false,
               'status'    => 500,
               // 'errors'    => ['Unexpected error occured, kindly contact system admin'],
               'message'   => __('Piece Mark Used Can Not Deleted'),
           ],500);
       }else
       {
           try {
               if ($pieceMark->delete()) {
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
    public function getPieceMarksByBuilding(PieceMarksByBuildingRequest $request){

        if (!Auth::user()->hasPermission('Piece Marks', 'Read')) {
            abort(403);
        }
        return Building::find($request->id)->pieceMarks;
    }
}
