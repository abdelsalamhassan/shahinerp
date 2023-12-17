<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Grade;
use Modules\Production\Entities\Length;
use Modules\Production\Entities\MarkPart;
use Modules\Production\Entities\PartListFile;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Entities\TeklaFile;
use Modules\Production\Http\Requests\PartListFileRequest;
use Modules\Strumis\Entities\Contract;
use Yajra\DataTables\Facades\DataTables;

class PartListFileController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return JsonResponse; Renderable
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('Part List Files', 'Read') && !Auth::user()->hasPermission('Part List Files', 'Create')) {
            abort(403);
        }
        $pageTitle = __('production::production.all_ami_part_list_files');
        $dataFiles = PartListFile::with(['user', 'building.zone.job.contract'])->select('part_list_files.*');
        $jobs = Job::with('zones.buildings', 'contract')->latest()->get();
        if ($request->ajax()) {
            return DataTables::of($dataFiles)
                ->addColumn('options', function ($partList) {
                    $pieces = Piece::whereHas('parts', function ($q) use ($partList) {
                        $q->where('part_id', $partList->id);
                    })->get();
                    return (!count(($pieces)) ? '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('partList.destroy', $partList->id) . '" >'
                            . csrf_field()
                            . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit" style="margin-left: 10px;">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>' : '') .

                        '<a href="' . route('partList.show', $partList->id) . '" class="btn btn-primary btn-icon-anim btn-square btn-xsm" >
                                                    <i class="fa fa-download"></i>
                                                </a>';
                })->editColumn('is_imported', function ($partList) {
                    return $partList->is_imported ? '<i class="fa fa-lg fa-check-circle text-success"></i>' : '<i class="fa fa-lg fa-times-circle text-danger"></i>';
                })
                ->rawColumns(['options', 'is_imported'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::partListFiles.index', compact('pageTitle', 'dataFiles', 'jobs'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(PartListFileRequest $request)
    {
        if (!Auth::user()->hasPermission('Part List Files', 'Create')) {
            abort(403);
        }
        $org_file_name = $request->file('part_list_file')->getClientOriginalName();
        $filePath = $request->file('part_list_file')->store('partList');
        if (!$filePath) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'errors'    => [],
                'message' => __('production::production.Failed_To_Store_Data_File'),
            ], 500);
        }

        $bool_no_revision = $request->check_no_revision;
        $old_data = collect();
        $building_parts = collect();

        $building = Building::with(['partFiles', 'pieceMarks' => function ($q) {
            $q->withCount('pieces');
        },'pieceMarks.parts.buildingPart.profileSize','pieceMarks.parts.buildingPart.grade','pieceMarks.parts.buildingPart.length'])->find($request->building_id);

        if ($building->partFiles->count()) {
            $building_parts = $building->buildingParts()->with(['profileSize','grade','length'])->get();
        }
        $old_data = $building->pieceMarks;

        $partList = [];
        $path = storage_path('app/' . $filePath);
        $counter = 1;
        $currPm = '';
        $profileIndex = 0;
        $gradeIndex = 0;
        $auth_id = auth()->id();


        try {
            $fp = new \SplFileObject($path);
            $fp->seek(13);
            while (!$fp->eof()) {
                $row = trim($fp->current());
                if (
                    stripos($row, 'AL SHAHIN CO. FOR METAL INDUSTRIES LTD.') === false && stripos($row, 'P.O. BOX 99 RIYADH 11383, SAUDI ARABIA') === false &&
                    stripos($row, 'ASSEMBLY PART LIST') === false && stripos($row, '...........') === false &&
                    stripos($row, '===') === false &&
                    stripos($row, 'CLIENT') === false && stripos($row, 'JOB NO') === false && stripos($row, 'PROJECT') === false &&
                    stripos($row, 'Assembly') === false && stripos($row, 'TEKLA STRUCTURES') === false && strlen($row) > 10
                ) {
                    $arr = preg_split('/\s+/', $row, -1, PREG_SPLIT_NO_EMPTY);//preg_split('/( )\\1+/', $row, null, PREG_SPLIT_NO_EMPTY);//sscanf($row,'%s%u%s%s%u%f%f');

                    if (count($arr) == 4) {
                        $currPm = $arr[0];
                        $partList[$currPm] = $arr;
                        $partList[$currPm]['parts'] = [];
                    } else {
                        $part_arr = $arr;
                        if (count($part_arr) < 6) {
                            if (!$profileIndex || !$gradeIndex) {
                                throw new \Exception('Failed to identify parameters for line No.:' . $fp->key(), 663);
                            }
                            $errorStr = $part_arr[2];
                            $profile = trim(substr($errorStr, 0, $gradeIndex - $profileIndex));
                            $grade = trim(substr($errorStr, strlen($profile)));
                            $part_arr[2] = $profile;
                            array_splice($part_arr, 3, 0, [$grade]);
                        } else if (count($part_arr) == 6) {
                            if ($gradeIndex > 0) {
                                $newGradeIndex = strpos($row, $part_arr[3]);
                                if ($gradeIndex > $newGradeIndex) {
                                    throw new \Exception('Failed to identify item grade please make sure that first part record contains grade clearly for line No.:' . $fp->key()." , ($gradeIndex:$newGradeIndex)", 663);
                                } else {
                                    $lengthIndex = strpos($row, $part_arr[4], $gradeIndex);
                                    $profile = trim(substr($row, $profileIndex, $gradeIndex - $profileIndex));
                                    $grade = trim(substr($row, $gradeIndex, $lengthIndex - $gradeIndex));
                                    $part_arr[2] = $profile;
                                    $part_arr[3] = $grade;
                                }
                            } else {
                                $profileIndex = strpos($row, $part_arr[2]);
                                $gradeIndex = strpos($row, $part_arr[3]);
                            }
                        }
                        $partList[$currPm]['parts'][] = $part_arr;
                    }

                    $mark = $building->pieceMarks->where('name', $currPm)->first();
                    if (!$mark || $mark->pieces_count != $partList[$currPm][1]) {
                        throw new \Exception('Part List Mark Quantity Does Not Match Assembly Mark Quantity for Mark : ' . $currPm, 663);
                    }
                }
                $counter++;
                $fp->next();
            }
        } catch (\Exception $e) {
            if ($e->getCode()==663){
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['Error'],
                    'message'   => $e->getMessage(),
                ],500);
            }else{
                Log::error($e->getMessage());
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['Unexpected error occurred'],
                    'message'   => __('Unexpected error occurred'),
                ],500);
            }
        }

        if ($building->pieceMarks()->count() != count($partList)) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Error'],
                'message'   => 'Part List Marks Count Does Not Match Assembly List Marks Count ' . $building->pieceMarks()->count() . ':' . count($partList),
            ],500);
        }

//        dd(($partList));

        $grades = Grade::all();
        $lengths = Length::all();
        $profileSizes = ProfileSize::all();
        DB::beginTransaction();
        try {
            $dataFile = PartListFile::create([
                'building_id' => $building->id,
                'original_file_name' => $org_file_name,
                'file_path' => $filePath,
                'notes' => $request->part_list_file_notes,
                'created_by' => $auth_id
            ]);

            foreach ($partList as $markName => $markData) {
                $mark = $old_data->where('name', $markName)->first();
                $bool_is_mark_revision = false;
                if (isset($markData['parts']) && is_array($markData['parts']) && !empty($markData['parts'])) {
                    $part_names = [];
                    foreach ($markData['parts'] as $partData) {
                        $part_names[]=$partData[0];
                        $part_exists = $mark->parts->filter(function ($part) use($partData){
                            return $part->buildingPart->name == $partData[0];
                        })->first();

                        $grade = $grades->where('name', $partData[3])->first();
                        if(!$grade){
                            $grade = Grade::create([
                                'name' => $partData[3],
                                'created_by' => $auth_id
                            ]);
                            $grades->add($grade);
                        }
                        $length = $lengths->where('value', $partData[4])->first();
                        if (!$length) {
                            $length = Length::create([
                                'value' => $partData[4],
                                'created_by' => $auth_id
                            ]);
                            $lengths->add($length);
                        }
                        $profileSize = $profileSizes->where('name', $partData[2])->first();
                        if (!$profileSize) {
                            $profileSize = ProfileSize::create([
                                'name' => $partData[2],
                                'created_by' => $auth_id
                            ]);
                            $profileSizes->add($profileSize);
                        }

                        if($part_exists){
                            $quantity = $part_exists->quantity;
                            if($quantity != $partData[1]){
                                $bool_is_mark_revision = true;
                                $part_exists->quantity = $partData[1];
                                $part_exists->save();
                            }

                            $building_part = $part_exists->buildingPart;
                            if(
                                ($building_part->profile_size_id!=$profileSize->id) ||
                                ($building_part->grade_id!=$grade->id) ||
                                ($building_part->length_id!=$length->id && (abs(intval($building_part->length->value)-intval($length->value)) > 1))
                            ){
                                $bool_is_mark_revision = true;
                                $building_part->profile_size_id=$profileSize->id;
                                $building_part->grade_id=$grade->id;
                                $building_part->length_id=$length->id;
                                $building_part->save();
                            }
                        }
                        else{
                            $building_part = $building_parts->where('name',$partData[0])->first();
                            if(!$building_part){
                                $building_part = BuildingPart::create([
                                    'building_id' => $building->id,
                                    'part_file_id' => $dataFile->id,
                                    'profile_size_id' => $profileSize->id,
                                    'grade_id' => $grade->id,
                                    'name' => $partData[0],
                                    'length_id' => $length->id,
                                    'weight' => $partData[5],
                                    'created_by' => $auth_id
                                ]);
                                $building_parts->add($building_part);
                            }

                            if(count($mark->parts)){
                                $bool_is_mark_revision = true;
                            }
                            $mark->parts()->save(new MarkPart(['part_id' => $building_part->id, 'quantity' => $partData[1], 'created_by' => $auth_id]));
                        }
                    }

                    if (count($mark->parts)) {
                        $removed_parts = $mark->parts->filter(function ($part) use ($part_names) {
                            return !in_array($part->buildingPart->name, $part_names);
                        });
                        if (count($removed_parts)) {
                            $bool_is_mark_revision = true;
                            $mark->parts()->whereIn('id', $removed_parts->pluck('id'))->delete();
                        }
                    }

                    if($bool_is_mark_revision){
                        if (!$bool_no_revision) {
                            $mark->revision += 1;
                        }
                        $mark->save();
                        $mark->pieces()->update(['revision'=>$mark->revision]);;
                    }
                }
            }

            $dataFile->is_imported = true;
            $dataFile->save();

            DB::commit();
            return response()->json([
                'success' => true,
                'status' => 200,
                'errors' => [],
                'message' => __('production::production.Data_File_Has_Been_Uploaded_Successfully'),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Storage::delete($filePath);
            Log::error($e->getMessage());
            Log::error($e->getTraceAsString());
            if ($e->getCode() == 663) {
                return response()->json([
                    'success' => false,
                    'status' => 500,
                    //'errors'    => ['Unexpected error occured, kindly contact system admin'],
                    'message' => $e->getMessage(),
                ], 500);
            } else {
                return response()->json([
                    'success' => false,
                    'status' => 500,
                    //'errors'    => ['Unexpected error occured, kindly contact system admin'],
                    'message' => __('production::production.Failed_To_Upload_Data_File'),
                ], 500);
            }
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        if (!Auth::user()->hasPermission('Part List Files', 'Read')) {
            abort(403);
        }
        $file = PartListFile::findOrFail($id);
        $path = storage_path('app/' . $file->file_path);

        return response()->download($path, $file->original_file_name);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(PartListFile $partList)
    {
        if (!Auth::user()->hasPermission('Part List Files', 'Delete')) {
            abort(403);
        }
        try {
            $pieces = Piece::whereHas('parts', function ($q) use ($partList) {
                $q->where('part_id', $partList->id);
            })->get();
        if (!count(($pieces))) {
                 BuildingPart::where([
                    'building_id' => $partList->building_id,
                ])->delete();
               MarkPart::whereHas('mark',function($q)use($partList){
                   $q->where('building_id',$partList->building_id);
               })->delete();

                if ($partList->delete()) {
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   => __('production::production.file_deleted_successfully'),
                    ],200);
                } else {
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الاضافه'],
                        'message'   => __('production::production.failed_to_delete_file'),
                    ],500);
                }
            }else {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => __('production::production.can_not_delete_imported_file'),
            ],500);
        }
        }catch (\Throwable $e) {
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.failed_to_delete_file'),
            ],500);
            }
    }
}
