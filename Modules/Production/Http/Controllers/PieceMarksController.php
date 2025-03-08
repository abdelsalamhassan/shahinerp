<?php

namespace Modules\Production\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\Grade;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\MarkPart;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceLog;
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
        $pieceMarks = PieceMark::with(['profileName','profileSize','user','building.zone.job.contract','length','parts','pieces'=>function($q){
            $q->groupBy('mark_id')->select('mark_id',DB::raw('count(*) as pieces_count'));
        }]);//->withCount('pieces');

        if($request->mark_id){
            $pieceMarks->where('id',$request->mark_id);
        }else if($request->building_id){
            $pieceMarks->where('building_id',$request->building_id);
        }else if($request->zone_id){
            $pieceMarks->whereHas('building',function ($q)use($request){
                $q->where('zone_id',$request->zone_id);
            });
        }else if($request->job_id){
            $pieceMarks->whereHas('building.zone',function ($q)use($request){
                $q->where('job_id',$request->job_id);
            });
        }
        $pieceMarks->select('piece_marks.*');
        if($request->ajax()){
            return DataTables::of($pieceMarks)
                ->addColumn('count',function($mark){
                    return $mark->pieces->first()?->pieces_count??0;
                })
                ->addColumn('options',function ($row){
                    return '
                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_add_mark_part" data-url="'.route('pieceMarks.assignPart',$row->id).'"  data-id="'.$row->id.'">
                              <i class="fa fa-plus"></i> </button>
                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_pieceMark_btn" >
                              <i class="fa fa-pencil"></i> </button>

                              ' . '
                               '.($row->drawing_path?'
                            <a href="'. route('pieceMarks.downloadDrawing',['drawing' => $row->id]) . '" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm" title="Download Piece Mark Drawing"><i class="fa fa-download" ></i></button>
                            </a> ': '').'

                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('pieceMark.delete', ['id' => $row->id]) . '" >'
                        . csrf_field()
                        . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>';
                })
                ->editColumn('is_painted',function($mark){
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
        $pageTitle= __('production::production.all_pieceMarks');
        $profileNames  = ProfileName::all();
        $profileSizes  = ProfileSize::all();
        $lengths    = Length::all();
        $grades     = Grade::all();
        $jobs       = Job::with('contract')->get();
        return view('production::pieceMarks.index',compact('pageTitle','lengths','pieceMarks','profileNames','profileSizes','grades','jobs'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return JsonResponse
     */
    public function store(PieceMarkRequest $request)
    {
        if (!Auth::user()->hasPermission('Piece Marks', 'Create')) {
            abort(403);
        }
        $piecemark = new PieceMark();
        $piecemark->building_id = $request->building_id;
        $piecemark->profile_name_id = $request->profile_name_id;
        $piecemark->profile_size_id = $request->profile_size_id;
        $piecemark->name = $request->name;
        $piecemark->length_id = $request->length_id;
        $piecemark->area = $request->area;
        $piecemark->weight = $request->weight;
        $piecemark->is_painted = $request->is_painted;
        $piecemark->is_galvanized = $request->is_galvanized;
        $piecemark->is_fitup = $request->is_fitup;
        $piecemark->created_by = Auth::id();
        try {
            if ($piecemark->save()) {
                $this->addPieces($request , $piecemark);
                return response()->json([
                    'success' => true,
                    'status' => 200,
                    'errors' => [],
                    'message' => __('production::production.added_successfully'),
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'status' => 500,
                    'errors' => ['فشلت عملية الاضافه'],
                    'message' => __('production::production.add_failed'),
                ], 500);
            }
        } catch (\Throwable $e) {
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
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit(Request $request)
    {
        if (!Auth::user()->hasPermission('Piece Marks', 'Update')) {
            abort(403);
        }
        $pieceMark  = PieceMark::with('profileName','profileSize','user','building.zone.job','length','pieces')->find($request->id);
        return response()->json($pieceMark);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return JsonResponse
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
                    $mark->pieces()->update([  'revision' =>  $request -> revision_num ]);
                    $this->addPieces($request , $mark);

                        foreach ($mark->pieces as $piece) {
                            if ($request->revision_num) {
                            $pieceLog = new PieceLog;
                            $pieceLog->loggable_id = $piece->id;
                            $pieceLog->loggable_type = 'Piece';
                            $pieceLog->action_type = "New Revision Released";
                            $pieceLog->action_description = "New Revision Released";
                            $pieceLog->action_date = Carbon::now()->toDateTimeString();
                            $pieceLog->additional_data = json_encode($piece);
                            $pieceLog->user_id = Auth::id();
                            $pieceLog->save();
                        }
                    }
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
                'message'   => __('production::production.this PieceMark not Found'),
            ],500);
        }

       $usedPiece = $pieceMark->pieces;
       if (count($usedPiece) )
       {
           return response()->json([
               'success'   => false,
               'status'    => 500,
               'message'   => __('production::production.Can Not Delete Used PieceMark'),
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
                   'errors'    => [__('production::production.unexpected error occured, kindly contact system admin')],
                   'message'   => __('production::production.delete_failed'),
               ],500);
           }
       }
    }

    public function getPieceMarksByBuilding(PieceMarksByBuildingRequest $request)
    {
        $marks      = Building::find($request->id)->pieceMarks;
        $revisions  = Piece::whereHas('mark',function($q)use($request){
            $q->where('building_id',$request->id);
        })->orderBy('revision','asc')->distinct('revision')->pluck('revision')->toArray();
        return response()->json(compact('marks','revisions'));
//        return Building::find($request->id)->pieceMarks;
    }

    public function addNewPart (Request $request)
    {
        $request->validate([
            'part_mark_id'  => 'required|integer|exists:piece_marks,id',
            'part_id'       => 'required|integer|exists:building_parts,id',
            'part_quantity' => 'required|integer|min:1',
        ]);
        $pieceMark = PieceMark::find($request->part_mark_id);

        if ($pieceMark->pieces()->whereNotNull('preparation_date')->count()) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => __('production::production.Some pieces have already passed preparation phase'),
            ], 500);
        }
        if ($pieceMark->parts->where('part_id',$request->part_id)->count()) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => __('production::production.Part already exists on mark number'),
            ], 500);
        }
        $save = $pieceMark->parts()->save(new MarkPart([
            'part_id' => $request->part_id,
            'quantity' => $request->part_quantity,
            'created_by' => Auth::id(),
        ]));
        if ($save) {
            $pieceMark->refresh();
            $markParts = $pieceMark->parts->load('buildingPart.profileSize','buildingPart.grade','buildingPart.length')->sortByDesc('id')->values()->all();
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'data'      => ['markParts'=> $markParts],
                'message'   => __('production::production.Quantity Part Added Successfully'),
            ],200);
        }

        return response()->json([
            'success' => false,
            'status' => 500,
            'message' => __('production::production.Failed to add mark part'),
        ], 500);
    }

    public function getBuildingParts(PieceMark $pieceMark)
    {
        $buildingParts  = $pieceMark->building->buildingParts;
        $markParts      = $pieceMark->parts->load('buildingPart.profileSize','buildingPart.grade','buildingPart.length')->sortByDesc('id')->values()->all();
        return response()->json(['buildingParts'=> $buildingParts,'markParts'=> $markParts]);
    }

    public function destroyPart(MarkPart $partID , Request $request)
    {

        $pieceMark = PieceMark::find($partID->mark_id);
        if ($pieceMark->pieces()->whereNotNull('preparation_date')->count()) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => __('production::production.Some pieces have already passed preparation phase'),
            ], 500);
        }

        $deletePart = $pieceMark->parts()->where('id' , $partID->id)->delete();

        if ($deletePart) {
            $pieceMark->refresh();
            $markParts = $pieceMark->parts->load('buildingPart.profileSize','buildingPart.grade','buildingPart.length')->sortByDesc('id')->values()->all();
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'data'      => ['markParts'=> $markParts],
                'message'   => __('production::production.Quantity Part Deleted Successfully'),
            ],200);
        }
        return response()->json([
            'success' => false,
            'status' => 500,
            'message' => __('production::production.Failed to delete mark part'),
        ], 500);

    }

    public function getBuildingMarks(Request $request)
    {
        $request->validate([
            'id'=>'required|integer|exists:buildings'
        ]);
        $marks = PieceMark::where('building_id',$request->id)->get();
        return response()->json(['marks'=>$marks]);
    }

    public function getPieceRevisionByMarks(Request $request)
    {
        $request->validate([
            'id'=>'required|integer|exists:piece_marks'
        ]);
        $revisions  = Piece::where('mark_id',$request->id)->orderBy('revision','asc')->distinct('revision')->pluck('revision')->toArray();
        return response()->json(['revisions'=>$revisions]);
    }

    private function addPieces(Request $request,PieceMark $mark)
    {
        if ( intval($request->piece_quantity) > 0) {
            $mark->load('building.zone.job.contract');
            DB::beginTransaction();
            try {
                $quantity = intval($request->piece_quantity);
                $start = $mark->pieces()->withTrashed()->count()+1;
                for ($i = $start; $i < $start + $quantity; $i++) {
                    $piece = Piece::create([
                        'mark_id' => $mark->id,
                        'revision' => $request->revision_num,
                        'barcode' => str_replace(' ', '', $mark->building->zone->job->contract->Name) .
                            '-' . str_replace(' ', '', $mark->building->zone->name) .
                            '-' . str_replace(' ', '', $mark->name) .
                            '-' . ($i),
                        'created_by' => auth()->id(),
                    ]);
                }
                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
            }
        }
    }

    public function storeDrawing(Request $request)
    {
        if (!Auth::user()->hasPermission('Piece Marks Drawing', 'Create')) {
            abort(403);
        }
        $request->validate([
            'drawing_building_id' => 'required|exists:buildings,id',
            'file'                => 'nullable|mimes:pdf|max:2048',
        ]);


        if ($request->hasFile('file')) {
            $org_file_name = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);
            $filePath = $request->file('file')->store('piece_mark_drawing');

            $pieceMarks = PieceMark::where('building_id', $request->drawing_building_id)->where('name', $org_file_name)->first();
            if (!$pieceMarks) {
                return response()->json([
                    'success' => false,
                    'status' => 500,
                    'errors' => ['فشلت عملية الإضافة'],
                    'message' => __('Piece Mark Does Not Exist In This Building or Zones Or ScsJob'),
                ], 500);
            }

            DB::beginTransaction();
            try{
//                // Delete the old file if it exists
                if ($pieceMarks->drawing_path ) {
                    Storage::delete($pieceMarks->drawing_path);
                }

                $pieceMarks->drawing_path = $filePath;

                if ($pieceMarks->save()) {
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'status' => 200,
                        'errors' => [],
                        'message' => __('Drawing Uploaded Successfully'),
                    ], 200);
                } else {
                    return response()->json([
                        'success' => false,
                        'status' => 500,
                        'errors' => ['فشلت عملية الإضافة'],
                        'message' => __('Failed To Upload Drawing'),
                    ], 500);
                }

            }catch (\Exception $e){
                DB::rollBack();
                Storage::delete($filePath);
                Log::error($e->getMessage());
//                return response()->json([
//                    'success'   => false,
//                    'status'    => 500,
//                    'errors'    => ['Unexpected error occurred, kindly contact system admin'],
//                    'message'   => __('production::production.Adding has been failed'),
//                ],500);
            }
        }

    }

    // download file with open it automatically
    public function downloadDrawing(PieceMark $drawing)
    {
        if (!Auth::user()->hasPermission('Piece Marks Drawing', 'Read')) {
            abort(403);
        }
        if ($drawing->drawing_path) {

            return Storage::download($drawing->drawing_path,$drawing->name.' Drawing.'.'pdf');
        } else {
            return back()->withErrors(['error_message', 'Drawing not available for download.']);
        }
    }

    // Download File and open it directly  in the browser
//    public function downloadDrawing(PieceMark $drawing)
//    {
//        if (!Auth::user()->hasPermission('Piece Marks Drawing', 'Read')) {
//            abort(403);
//        }
//
//        if ($drawing->drawing_path && Storage::exists($drawing->drawing_path)) {
//            $filePath = $drawing->drawing_path;
//            $fileName = $drawing->name . ' Drawing.pdf';
//
//            return response()->file(Storage::path($filePath), [
//                'Content-Type' => 'application/pdf',
//                'Content-Disposition' => 'inline; filename="' . $fileName . '"'
//            ]);
//        } else {
//            return back()->withErrors(['error_message' => __('Drawing not available for download.')]);
//        }
//    }

}
