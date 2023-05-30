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

//        if (!Auth::user()->hasPermission('Part List Files', 'Read') && !Auth::user()->hasPermission('Tekla Files', 'Create')) {
//            abort(403);
//        }
        $pageTitle = __('production::production.all_ami_part_list_files');
        $dataFiles = PartListFile::with(['user', 'building.zone.job.contract']);
        $jobs = Job::with('zones.buildings', 'contract')->latest()->get();
        if ($request->ajax()) {
            return DataTables::of($dataFiles)
                ->addColumn('options', function ($partList) {
                    return ((!$partList->is_imported) ? '
                            <form class="inline-block frm_del_vClassification"   method="post"
                                  action="' . route('partList.destroy', $partList->id) . '" >'
                            . csrf_field()
                            . method_field('delete') . '
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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
        /*if (!Auth::user()->hasPermission('Part List Files', 'Create')) {
            abort(403);
        }*/

        $contract = Contract::find($request->contract_id);
        $org_file_name = $request->file('part_list_file')->getClientOriginalName();
        $filePath = $request->file('part_list_file')->store('partList');
        if (!$filePath) {
            return response()->json([
                'success' => false,
                'status' => 500,
//                'errors'    => ['فشلت عملية حفظ الملف'],
                'message' => __('production::production.Failed_To_Store_Data_File'),
            ], 500);
        }
//        dd($request->file('part_list_file')->getMimeType(),$request->file('part_list_file')->getContent());
        $partList = [];
        $path = storage_path('app/' . $filePath);
        $counter = 1;
        $currPm = '';
        $profileIndex = 0;
        $gradeIndex = 0;
        DB::beginTransaction();
        try {
            $fp = new \SplFileObject($path);
            $fp->seek(13);
            while (!$fp->eof()) {
                $row = $fp->current();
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
                                    throw new \Exception('Failed to identify item grade please make sure that first part record contains grade clearly', 663);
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
                }
                $counter++;
                $fp->next();
            }

            $building = Building::with(['partFiles', 'pieceMarks' => function ($q) {
                $q->withCount('pieces');
            }])->find($request->building_id);
            if ($building->partFiles->count()) {
                throw new \Exception('Part List Has been already imported for this building ', 663);
            }
            if ($building->pieceMarks()->count() != count($partList)) {
                throw new \Exception('Part List Marks Count Does Not Match Assembly List Marks Count ' . $building->pieceMarks()->count() . ':' . count($partList), 663);
            }
            $dataFile = PartListFile::create([
                'building_id' => $building->id,
                'original_file_name' => $org_file_name,
                'file_path' => $filePath,
                'notes' => $request->part_list_file_notes,
                'created_by' => auth()->id()
            ]);
            foreach ($partList as $markName => $markData) {
                $mark = $building->pieceMarks->where('name', $markName)->first();
                if (!$mark || $mark->pieces_count != $markData[1]) {
                    throw new \Exception('Part List Mark Quantity Does Not Match Assembly Mark Quantity for Mark : ' . $markName, 663);
                }
                if (isset($markData['parts']) && is_array($markData['parts']) && !empty($markData['parts'])) {
                    foreach ($markData['parts'] as $partData) {
                        $grade = Grade::where('name', $partData[3])->first() ?: Grade::create([
                            'name' => $partData[3],
                            'created_by' => auth()->id()
                        ]);
                        $profileSize = ProfileSize::where('name', $partData[2])->first() ?: ProfileSize::create([
                            'name' => $partData[2],
                            'created_by' => auth()->id()
                        ]);

                        $length = Length::where('value', $partData[4])->first() ?: Length::create([
                            'value' => $partData[4],
                            'created_by' => auth()->id()
                        ]);
                        $part = BuildingPart::where([
                            'building_id' => $building->id,
                            'name' => $partData[0]
                        ])->first() ?: BuildingPart::create([
                            'building_id' => $building->id,
                            'part_file_id' => $dataFile->id,
                            'profile_size_id' => $profileSize->id,
                            'grade_id' => $grade->id,
                            'name' => $partData[0],
                            'length_id' => $length->id,
                            'weight' => $partData[5],
                            'created_by' => auth()->id()
                        ]);
                        $mark->parts()->save(new MarkPart(['part_id' => $part->id, 'quantity' => $partData[1], 'created_by' => auth()->id()]));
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
//        if (!Auth::user()->hasPermission('Part List Files', 'Read')) {
//            abort(403);
//        }
        $file = PartListFile::findOrFail($id);
        $path = storage_path('app/' . $file->file_path);

        return response()->download($path, $file->original_file_name);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(PartListFile $partList)
    {
        try {
        if (!$partList->is_imported) {
                 BuildingPart::where([
                    'building_id' => $partList->building_id,
                ])->delete();
               // $partList->building->buildingPart()->delete();

               MarkPart::whereHas('mark',function($q)use($partList){
                   $q->where('building_id',$partList->building_id);
               })->delete();

                if ($partList->delete()) {
                    //return back()->with('success_msg', 'production::production.file_deleted_successfully');
                    return response()->json([
                        'success'   => true,
                        'status'    => 200,
                        'errors'    => [],
                        'message'   => __('production::production.file_deleted_successfully'),
                    ],200);
                } else {
                    //return back()->withErrors(['error_msg' => 'production::production.failed_to_delete_file']);
                    return response()->json([
                        'success'   => false,
                        'status'    => 500,
                        'errors'    => ['فشلت عملية الاضافه'],
                        'message'   => __('production::production.failed_to_delete_file'),
                    ],500);
                }
            }else {
           // return back()->withErrors(['error_msg' => 'production::production.can_not_delete_imported_file']);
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
                //return back()->withErrors(['error_msg' => 'production::production.failed_to_delete_file']);
            }
    }
}
