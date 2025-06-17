<?php

namespace Modules\Production\Http\Controllers;

use App\Imports\RowsImport;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel as Excel;
use Modules\Management\Entities\User;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\BuildingPart;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\length;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Entities\TeklaFile;
use Modules\Production\Entities\Zone;
use Modules\Production\Events\TeklaFileUploaded;
use Modules\Strumis\Entities\Contract;
use Illuminate\Support\Facades\Storage;
use Modules\Production\Entities\MarkPart;
use Modules\Production\Entities\PartListFile;
use Modules\Production\Http\Requests\TeklaFileRequest;
use \PhpOffice\PhpSpreadsheet\Shared\Date;
use Yajra\DataTables\Facades\DataTables;

class TeklaFilesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Tekla Files', 'Read') && !Auth::user()->hasPermission('Tekla Files', 'Create')) {
            abort(403);
        }
        $pageTitle        = __('production::production.AMI Assembly List Files');
        $dataFiles        = TeklaFile::with(['user','building.zone.job.contract', 'building.zone' , 'building'])->select('tekla_files.*');
        $strumisContracts = Contract::latest()->get();
        $lang             = app()->getLocale();
        if(request()->ajax()){
            return DataTables::of($dataFiles)
                ->addColumn('tbl_options' , function ($dataFile){
                    return'
                        <a href= "'.route('teklaFiles.download',$dataFile->id).'" class="btn btn-primary btn-icon-anim btn-square btn-xsm" >
                        <i class="fa fa-download"></i>
                         </a>
                        <form class="inline-block frm_del_vClassification"   method="post"
                                action="'.route('teklaFile.delete',['id'=>$dataFile->id]).'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteFile">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
                ->editColumn('is_imported' , function($dataFile){
                return ($dataFile->is_imported)?'<i class="fa fa-lg  fa-check-circle text-success"></i>':'<i class="fa fa-lg fa-times-circle text-danger"></i>';
               })
                ->rawColumns(['tbl_options' , 'is_imported'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::files.index',compact(['pageTitle','dataFiles','strumisContracts' , 'lang']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(TeklaFileRequest $request)
    {
        if (!Auth::user()->hasPermission('Tekla Files', 'Create')) {
            abort(403);
        }
        $contract = Contract::find($request->contract_id);
        $org_file_name = $request->file('tekla_file')->getClientOriginalName();
        $filePath = $request->file('tekla_file')->store('tekla');

        if(!$filePath){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية رفع الملف'],
                'message'   => __('Failed to upload file'),
            ],500);
        }
        $excelData = Excel::toArray(new RowsImport,$filePath,null, \Maatwebsite\Excel\Excel::XLSX);
        if((!is_array($excelData)) || count($excelData) > 1 || empty($excelData[0]) || count($excelData[0]) < 7 || count($excelData[0][0]) < 9){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['خطأ فى تنسيق الملف'],
                'message'   => __('production::production.Wrong Structure, empty File, multiple sheets or file error found'),
            ],500);
        }
        $date       = Date::excelToDateTimeObject($excelData[0][1][7]);
        $project    = $excelData[0][2][1];
        if($project !== $contract->Name){
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['بيانات المشروع غير متطابقة'],
                'message'   => __('production::production.Job Number Mismatch'),
            ],500);
        }
        $bool_no_revision = $request->check_no_revision;
        $old_data = collect();
        $new_data = collect();
        $auth_id = auth()->id();

        $job = Job::where('project_id', $request->contract_id)->first();
        if(!$job){
            $job = new Job([
                'project_id'    => $request->contract_id,
                'created_by'    => $auth_id,
            ]);
        }

        if($job->exists){
            if($request->zone_id!=-1){
                $zone = Zone::where('job_id', $job->id)->find($request->zone_id);
            }else {
                $zone = Zone::where([
                    ['job_id', '=', $job->id],
                    ['name', '=', $request->zone_name],
                ])->first();
            }
        }

        if(!isset($zone)){
            $zone = new Zone([
                'name'          => $request->zone_name,
                'created_by'    => $auth_id
            ]);
        }

        if($zone->exists){

            if ($request->building_id!=-1) {
                $building = Building::where('zone_id', $zone->id)->find($request->building_id);
            } else {
                $building = Building::where([
                    ['zone_id', '=', $zone->id],
                    ['name', '=', $request->building_name],
                ])->first();
            }
        }

        if(!isset($building)){
            $building = new Building([
                'name'          => $request->building_name,
                'created_by'    => $auth_id
            ]);
        }

        if ($building->exists) {
            $fileExists = TeklaFile::where('building_id', $building->id)->latest()->first();
            if ($fileExists) {
                $old_data = $building->pieceMarks()->with(['profileName','profileSize','length'])->withCount('pieces')->get();
            }
        }
        $profile_names_arr   = [];
        $profile_sizes_arr   = [];
        $lengths_arr         = [];

        try {
            for ($index = 5; $index < count($excelData[0]) - 1; $index++) {
                $row = $excelData[0][$index];
                if (empty($row)) {
                    throw new \Exception("Empty data rows found at row ({$index})", 663);
                }

                if (empty(trim($row[0])) || empty(trim($row[1])) || empty(trim($row[2])) || empty(trim($row[3])) || empty(trim($row[4])) || empty(trim($row[5])) || empty(trim($row[6]))) {
                    throw new \Exception("Empty row fields found at row ({$index})", 663);
                }
                if (
                    (!is_string(trim($row[0]))) ||
                    (!is_integer(($row[1]))) ||
                    (!is_string(trim($row[2]))) ||
                    (!is_string(trim($row[3]))) ||
                    (!is_integer(($row[4]))) ||
                    (!is_float(($row[5])) && !is_integer(($row[5]))) ||
                    (!is_float(($row[6])) && !is_integer(($row[6])))
                ) {
                    throw new \Exception("Incorrect fields data found at row ({$index})", 663);
                }


                $name = trim($row[0]);
                $quantity = intval(trim($row[1]));
                $profileName = trim($row[2]);
                $profileSize = trim($row[3]);
                $lengthVal = intval(trim($row[4]));
                $area = floatval(trim($row[5]));
                $weight = floatval(trim($row[6]));
                $isPainted = !empty(trim($row[7]));
                $isGalvanized = !empty(trim($row[8]));
                $isPreGalvanized = !empty(trim($row[9]));
                $isFitUp = empty(trim($row[10]));
                $profile_names_arr[] = $profileName;
                $profile_sizes_arr[] = $profileSize;
                $lengths_arr[] = $lengthVal;
                $pieceMark = new PieceMark([
                    'profileName' => $profileName,
                    'profileSize' => $profileSize,
                    'name' => $name,
                    'length' => $lengthVal,
                    'pieces_count' => $quantity,
                    'area' => $area,
                    'weight' => $weight,
                    'is_preGalvanized' => $isPreGalvanized,
                    'is_galvanized' => $isGalvanized,
                    'is_painted' => $isPainted,
                    'is_fitup' => $isFitUp,
                    'created_by' => $auth_id
                ]);
                $new_data->add($pieceMark);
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

        $profile_names   = ProfileName::whereIn('name', $profile_names_arr)->get();
        $profile_sizes   = ProfileSize::whereIn('name', $profile_sizes_arr)->get();
        $lengths         = Length::whereIn('value', $lengths_arr)->get();

        DB::beginTransaction();
        try{
            if(!$job->exists){
                $job->save();
            }
            if(!$zone->exists){
                $zone->job_id = $job->id;
                $zone->save();
            }
            if(!$building->exists){
                $building->zone_id = $zone->id;
                $building->save();
            }
            $dataFile = new TeklaFile([
                'building_id'       => $building->id,
                'original_file_name'=> $org_file_name,
                'file_path'         => $filePath,
                'notes'             => $request->tekla_file_notes,
                'created_by'        => $auth_id
            ]);
            $dataFile->save();
            foreach ($new_data as $mark){
                $profile_name = $profile_names->where('name',$mark->profileName)->first();
                if(!$profile_name){
                    $profile_name = ProfileName::create([
                        'name'      => $mark->profileName,
                        'created_by'=> $auth_id
                    ]);
                    $profile_names->add($profile_name);
                }

                $profile_size = $profile_sizes->where('name',$mark->profileSize)->first();
                if(!$profile_size){
                    $profile_size = ProfileSize::create([
                        'name'      => $mark->profileSize,
                        'created_by'=> $auth_id
                    ]);
                    $profile_sizes->add($profile_size);
                }

                $length = $lengths->where('value', $mark->length)->first();
                if(!$length){
                    $length = Length::create([
                        'value'     => $mark->length,
                        'created_by'=> $auth_id
                    ]);
                    $lengths->add($length);
                }
                $old_mark = $old_data->where('name',$mark->name)->first();
                if ($old_mark){
                    $changes = [
                        'is_fitup' => 0,
                        'is_galvanized' => 0,
                        'is_painted' => 0
                    ];
                    $bool_new_revision = false;
                    if($old_mark->profileName->name!=$mark->profileName){
                        $old_mark->profile_name_id = $profile_name->id;
                        $bool_new_revision = true;
                    }
                    if($old_mark->profileSize->name!=$mark->profileSize){
                        $old_mark->profile_size_id = $profile_size->id;
                        $bool_new_revision = true;
                    }
                    if($old_mark->length->value!=$mark->length){
                        $old_mark->length_id = $length->id;
                        $bool_new_revision = true;
                    }
                    if($old_mark->is_preGalvanized!=$mark->is_preGalvanized){
                        $old_mark->is_preGalvanized = $mark->is_preGalvanized;
                        $bool_new_revision = true;
                    }
                    if($old_mark->is_galvanized!=$mark->is_galvanized){
                        $old_mark->is_galvanized = $mark->is_galvanized;
                        $bool_new_revision = true;
                        $changes['is_galvanized'] = 1;
                    }
                    if($old_mark->is_painted!=$mark->is_painted){
                        $old_mark->is_painted = $mark->is_painted;
                        $bool_new_revision = true;
                        $changes['is_painted'] = 1;
                    }
                    if($old_mark->is_fitup!=$mark->is_fitup){
                        $old_mark->is_fitup = $mark->is_fitup;
                        $bool_new_revision = true;
                        $changes['is_fitup'] = 1;
                    }
                    // NEW CONDITION: Check and update the weight field
                    if ($old_mark->weight != $mark->weight) {
                        $old_mark->weight = $mark->weight;
                        $bool_new_revision = true;
                    }
                    if($old_mark->pieces_count!=$mark->pieces_count){
                        $bool_new_revision = true;
                        $new_revision_number = (!$bool_no_revision)?$old_mark->revision + 1:$old_mark->revision;
                        $pieces_diff = $mark->pieces_count-$old_mark->pieces_count;
                        if($pieces_diff > 0){
                            $pieces = [];
                            $start = $old_mark->pieces()->withTrashed()->count()+1;
                            for ($i = $start; $i < $start + $pieces_diff; $i++) {
                                $pieces[] = new Piece([
                                    'revision' => $new_revision_number,
                                    'barcode' => str_replace(' ', '', $contract->Name) .
                                        '-' . str_replace(' ', '', $zone->name) .
                                        '-' . str_replace(' ', '', $mark->name) .
                                        '-' . ($i),
                                    'created_by' => $auth_id,
                                ]);
                            }
                            $old_mark->pieces()->saveMany($pieces);
                        }else{
                            $old_mark->pieces()->orderByDesc('id')->take(abs($pieces_diff))->delete();
                        }

                    }
                    if($bool_new_revision){
                        if(!$bool_no_revision) {
                            $old_mark->revision += 1;
                        }
                        $old_mark->save();
                        $old_mark->pieces()->update(['revision'=>$old_mark->revision]);
                        if($changes['is_fitup'] && !$old_mark->is_fitup){
                            $old_status = [2,3];//Fitup
                            if($old_mark->is_galvanized){
                                $new_status = 4;//Galvanization
                            }else{
                                if($old_mark->is_painted){
                                    $new_status = 5;//Painting
                                }else{
                                    $new_status = 6;//Packing
                                }
                            }
                            $old_mark->pieces()->whereIn('status_id',$old_status)->update(['status_id'=>$new_status]);
                        }
                        if($changes['is_galvanized'] && !$old_mark->is_galvanized){
                            $old_status = [4];//Galvanization
                            if($old_mark->is_painted){
                                $new_status = 5;//Painting
                            }else{
                                $new_status = 6;//Packing
                            }
                            $old_mark->pieces()->whereIn('status_id',$old_status)->update(['status_id'=>$new_status]);
                        }
                        if($changes['is_painted'] && !$old_mark->is_painted){
                            $old_status = [5];//Painting
                            $new_status = 6;//Packing
                            $old_mark->pieces()->whereIn('status_id',$old_status)->update(['status_id'=>$new_status]);
                        }
                    }
                }else{
                    $mark->building_id = $building->id;
                    $mark->profile_name_id = $profile_name->id;
                    $mark->profile_size_id = $profile_size->id;
                    $mark->length_id = $length->id;

                    unset($mark->profileName);
                    unset($mark->profileSize);
                    unset($mark->length);
                    $pieces_count = $mark->pieces_count;
                    unset($mark->pieces_count);
                    $mark->save();
                    $pieces = [];
                    for($i=1;$i<=$pieces_count;$i++){
                        $pieces[] = new Piece([
                            'file_id'       => $dataFile->id,
                            'barcode'       =>str_replace(' ', '',$contract->Name).
                                '-'.str_replace(' ', '',$zone->name).
                                '-'.str_replace(' ', '',$mark->name).
                                '-'.($i),
                            'created_by'    => $auth_id
                        ]);
                    }
                    $mark->pieces()->saveMany($pieces);
                }
            }

            //delete marks code
            $removed_marks = $old_data->whereNotIn('name',$new_data->pluck('name'))->all();
            foreach ($removed_marks as $removed_mark){
                $removed_mark->pieces()->delete();
                $removed_mark->parts()->delete();
                $removed_mark->delete();
            }

            $dataFile->is_imported = true;
            $dataFile->save();
            DB::commit();
            TeklaFileUploaded::dispatch($dataFile);
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('production::production.assembly_has_been_uploaded'),
            ],200);
        }catch (\Exception $e){
            DB::rollBack();
            Storage::delete($filePath);
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occurred, kindly contact system admin'],
                'message'   => __('production::production.Adding has been failed'),
            ],500);
        }
    }

    // new version of store function that restore the old data to prevent duplicated entry
    // when upload file by mistake then need to upload the correct one make a duplicated entry
    // this version fix this issue
    /*
     public function store(TeklaFileRequest $request)
    {
        // Check user permissions
        if (!Auth::user()->hasPermission('Tekla Files', 'Create')) {
            abort(403);
        }

        // Retrieve contract and upload file
        $contract = Contract::find($request->contract_id);
        $org_file_name = $request->file('tekla_file')->getClientOriginalName();
        $filePath = $request->file('tekla_file')->store('tekla');

        // Handle file upload failure
        if (!$filePath) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية رفع الملف'],
                'message'   => __('Failed to upload file'),
            ], 500);
        }

        // Parse Excel file
        $excelData = Excel::toArray(new RowsImport, $filePath, null, \Maatwebsite\Excel\Excel::XLSX);
        if ((!is_array($excelData)) || count($excelData) > 1 || empty($excelData[0]) || count($excelData[0]) < 7 || count($excelData[0][0]) < 9) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['خطأ فى تنسيق الملف'],
                'message'   => __('production::production.Wrong Structure, empty File, multiple sheets or file error found'),
            ], 500);
        }

        // Validate project data
        $date = Date::excelToDateTimeObject($excelData[0][1][7]);
        $project = $excelData[0][2][1];
        if ($project !== $contract->Name) {
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['بيانات المشروع غير متطابقة'],
                'message'   => __('production::production.Job Number Mismatch'),
            ], 500);
        }

        // Initialize variables
        $bool_no_revision = $request->check_no_revision;
        $auth_id = auth()->id();
        $new_data = collect();

        // Set up Job, Zone, and Building
        $job = Job::where('project_id', $request->contract_id)->first() ?? new Job([
            'project_id'    => $request->contract_id,
            'created_by'    => $auth_id,
        ]);

        if ($job->exists && $request->zone_id != -1) {
            $zone = Zone::where('job_id', $job->id)->find($request->zone_id);
        } else {
            $zone = Zone::where(['job_id' => $job->id, 'name' => $request->zone_name])->first() ?? new Zone([
                'name'       => $request->zone_name,
                'created_by' => $auth_id,
            ]);
        }

        if ($zone->exists && $request->building_id != -1) {
            $building = Building::where('zone_id', $zone->id)->find($request->building_id);
        } else {
            $building = Building::where(['zone_id' => $zone->id, 'name' => $request->building_name])->first() ?? new Building([
                'name'       => $request->building_name,
                'created_by' => $auth_id,
            ]);
        }

        // Fetch existing piece marks, including soft-deleted ones
        $old_data = $building->pieceMarks()->withTrashed()->with(['profileName', 'profileSize', 'length'])->get();

        // Prepare arrays for bulk fetching related models
        $profile_names_arr = [];
        $profile_sizes_arr = [];
        $lengths_arr = [];

        // Process Excel data
        try {
            for ($index = 5; $index < count($excelData[0]) - 1; $index++) {
                $row = $excelData[0][$index];
                if (empty($row)) {
                    throw new \Exception("Empty data rows found at row ({$index})", 663);
                }

                if (empty(trim($row[0])) || empty(trim($row[1])) || empty(trim($row[2])) || empty(trim($row[3])) || empty(trim($row[4])) || empty(trim($row[5])) || empty(trim($row[6]))) {
                    throw new \Exception("Empty row fields found at row ({$index})", 663);
                }

                if (
                    (!is_string(trim($row[0]))) ||
                    (!is_integer((int)$row[1])) ||
                    (!is_string(trim($row[2]))) ||
                    (!is_string(trim($row[3]))) ||
                    (!is_integer((int)$row[4])) ||
                    (!is_float((float)$row[5]) && !is_integer((int)$row[5])) ||
                    (!is_float((float)$row[6]) && !is_integer((int)$row[6]))
                ) {
                    throw new \Exception("Incorrect fields data found at row ({$index})", 663);
                }

                $name = trim($row[0]);
                $quantity = intval(trim($row[1]));
                $profileName = trim($row[2]);
                $profileSize = trim($row[3]);
                $lengthVal = intval(trim($row[4]));
                $area = floatval(trim($row[5]));
                $weight = floatval(trim($row[6]));
                $isPainted = !empty(trim($row[7]));
                $isGalvanized = !empty(trim($row[8]));
                $isPreGalvanized = !empty(trim($row[9]));
                $isFitUp = empty(trim($row[10]));

                $profile_names_arr[] = $profileName;
                $profile_sizes_arr[] = $profileSize;
                $lengths_arr[] = $lengthVal;

                $new_data->add(new PieceMark([
                    'profileName'       => $profileName,
                    'profileSize'       => $profileSize,
                    'name'              => $name,
                    'length'            => $lengthVal,
                    'pieces_count'      => $quantity,
                    'area'              => $area,
                    'weight'            => $weight,
                    'is_preGalvanized'  => $isPreGalvanized,
                    'is_galvanized'     => $isGalvanized,
                    'is_painted'        => $isPainted,
                    'is_fitup'          => $isFitUp,
                    'created_by'        => $auth_id,
                ]));
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 663) {
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['Error'],
                    'message'   => $e->getMessage(),
                ], 500);
            }
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occurred'],
                'message'   => __('Unexpected error occurred'),
            ], 500);
        }

        // Fetch related models in bulk
        $profile_names = ProfileName::whereIn('name', array_unique($profile_names_arr))->get();
        $profile_sizes = ProfileSize::whereIn('name', array_unique($profile_sizes_arr))->get();
        $lengths = Length::whereIn('value', array_unique($lengths_arr))->get();

        // Start database transaction
        DB::beginTransaction();
        try {
            if (!$job->exists) $job->save();
            if (!$zone->exists) {
                $zone->job_id = $job->id;
                $zone->save();
            }
            if (!$building->exists) {
                $building->zone_id = $zone->id;
                $building->save();
            }

            $dataFile = new TeklaFile([
                'building_id'       => $building->id,
                'original_file_name'=> $org_file_name,
                'file_path'         => $filePath,
                'notes'             => $request->tekla_file_notes,
                'created_by'        => $auth_id,
            ]);
            $dataFile->save();

            // Process each piece mark from the new data
            foreach ($new_data as $mark) {
                $existing_mark = $old_data->where('name', $mark->name)->first();

                if ($existing_mark) {
                    // Restore if soft-deleted
                    if ($existing_mark->trashed()) {
                        $existing_mark->restore();
                        $existing_mark->pieces()->withTrashed()->restore();
                    }

                    // Track changes for revision
                    $changes = ['is_fitup' => 0, 'is_galvanized' => 0, 'is_painted' => 0];
                    $bool_new_revision = false;

                    // Update attributes if changed
                    if ($existing_mark->profileName->name != $mark->profileName) {
                        $existing_mark->profile_name_id = $profile_names->where('name', $mark->profileName)->first()->id;
                        $bool_new_revision = true;
                    }
                    if ($existing_mark->profileSize->name != $mark->profileSize) {
                        $existing_mark->profile_size_id = $profile_sizes->where('name', $mark->profileSize)->first()->id;
                        $bool_new_revision = true;
                    }
                    if ($existing_mark->length->value != $mark->length) {
                        $existing_mark->length_id = $lengths->where('value', $mark->length)->first()->id;
                        $bool_new_revision = true;
                    }
                    if ($existing_mark->is_preGalvanized != $mark->is_preGalvanized) {
                        $existing_mark->is_preGalvanized = $mark->is_preGalvanized;
                        $bool_new_revision = true;
                    }
                    if ($existing_mark->is_galvanized != $mark->is_galvanized) {
                        $existing_mark->is_galvanized = $mark->is_galvanized;
                        $bool_new_revision = true;
                        $changes['is_galvanized'] = 1;
                    }
                    if ($existing_mark->is_painted != $mark->is_painted) {
                        $existing_mark->is_painted = $mark->is_painted;
                        $bool_new_revision = true;
                        $changes['is_painted'] = 1;
                    }
                    if ($existing_mark->is_fitup != $mark->is_fitup) {
                        $existing_mark->is_fitup = $mark->is_fitup;
                        $bool_new_revision = true;
                        $changes['is_fitup'] = 1;
                    }
                    // NEW CONDITION: Check and update the weight field
                    if ($existing_mark->weight != $mark->weight) {
                        $existing_mark->weight = $mark->weight;
                        $bool_new_revision = true;
                    }

                    // Handle piece count changes
                    $current_pieces_count = $existing_mark->pieces()->count();
                    if ($mark->pieces_count != $current_pieces_count) {
                        $bool_new_revision = true;
                        $new_revision_number = (!$bool_no_revision) ? $existing_mark->revision + 1 : $existing_mark->revision;
                        $pieces_diff = $mark->pieces_count - $current_pieces_count;

                        if ($pieces_diff > 0) {
                            $pieces = [];
                            $start = $existing_mark->pieces()->withTrashed()->count() + 1;
                            for ($i = $start; $i < $start + $pieces_diff; $i++) {
                                $pieces[] = new Piece([
                                    'revision'  => $new_revision_number,
                                    'barcode'   => str_replace(' ', '', $contract->Name) . '-' .
                                        str_replace(' ', '', $zone->name) . '-' .
                                        str_replace(' ', '', $mark->name) . '-' . $i,
                                    'created_by'=> $auth_id,
                                ]);
                            }
                            $existing_mark->pieces()->saveMany($pieces);
                        } elseif ($pieces_diff < 0) {
                            $excess_count = abs($pieces_diff);
                            $existing_mark->pieces()->orderByDesc('id')->take($excess_count)->delete();
                        }
                    }

                    // Apply revision and status updates
                    if ($bool_new_revision) {
                        if (!$bool_no_revision) $existing_mark->revision += 1;
                        $existing_mark->save();
                        $existing_mark->pieces()->update(['revision' => $existing_mark->revision]);

                        if ($changes['is_fitup'] && !$existing_mark->is_fitup) {
                            $old_status = [2, 3]; // Fitup
                            $new_status = $existing_mark->is_galvanized ? 4 : ($existing_mark->is_painted ? 5 : 6);
                            $existing_mark->pieces()->whereIn('status_id', $old_status)->update(['status_id' => $new_status]);
                        }
                        if ($changes['is_galvanized'] && !$existing_mark->is_galvanized) {
                            $old_status = [4]; // Galvanization
                            $new_status = $existing_mark->is_painted ? 5 : 6;
                            $existing_mark->pieces()->whereIn('status_id', $old_status)->update(['status_id' => $new_status]);
                        }
                        if ($changes['is_painted'] && !$existing_mark->is_painted) {
                            $old_status = [5]; // Painting
                            $new_status = 6; // Packing
                            $existing_mark->pieces()->whereIn('status_id', $old_status)->update(['status_id' => $new_status]);
                        }
                    }
                } else {
                    // Create new piece mark
                    $profile_name = $profile_names->where('name', $mark->profileName)->first() ?? ProfileName::create([
                        'name'       => $mark->profileName,
                        'created_by' => $auth_id,
                    ])->refresh();
                    $profile_size = $profile_sizes->where('name', $mark->profileSize)->first() ?? ProfileSize::create([
                        'name'       => $mark->profileSize,
                        'created_by' => $auth_id,
                    ])->refresh();
                    $length = $lengths->where('value', $mark->length)->first() ?? Length::create([
                        'value'      => $mark->length,
                        'created_by' => $auth_id,
                    ])->refresh();

                    $new_mark = new PieceMark([
                        'building_id'       => $building->id,
                        'profile_name_id'   => $profile_name->id,
                        'profile_size_id'   => $profile_size->id,
                        'length_id'         => $length->id,
                        'name'              => $mark->name,
                        'area'              => $mark->area,
                        'weight'            => $mark->weight,
                        'is_preGalvanized'  => $mark->is_preGalvanized,
                        'is_galvanized'     => $mark->is_galvanized,
                        'is_painted'        => $mark->is_painted,
                        'is_fitup'          => $mark->is_fitup,
                        'created_by'        => $auth_id,
                    ]);
                    $new_mark->save();

                    // Create pieces for new mark
                    $pieces = [];
                    for ($i = 1; $i <= $mark->pieces_count; $i++) {
                        $pieces[] = new Piece([
                            'file_id'    => $dataFile->id,
                            'barcode'    => str_replace(' ', '', $contract->Name) . '-' .
                                str_replace(' ', '', $zone->name) . '-' .
                                str_replace(' ', '', $mark->name) . '-' . $i,
                            'created_by' => $auth_id,
                        ]);
                    }
                    $new_mark->pieces()->saveMany($pieces);
                }
            }

            // Soft-delete piece marks not in the new data
            $removed_marks = $old_data->whereNotIn('name', $new_data->pluck('name'))->whereNull('deleted_at');
            foreach ($removed_marks as $removed_mark) {
                $removed_mark->pieces()->delete();
                $removed_mark->delete();
            }

            // Finalize file import
            $dataFile->is_imported = true;
            $dataFile->save();
            DB::commit();
            TeklaFileUploaded::dispatch($dataFile);

            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('production::production.assembly_has_been_uploaded'),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Storage::delete($filePath);
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occurred, kindly contact system admin'],
                'message'   => __('production::production.Adding has been failed'),
            ], 500);
        }
    }

     */

    /**
     * Download Uploaded tekla file.
     * @param TeklaFile $file
     * @return Response
     */
    public function downloadFile(TeklaFile $file)
    {
        if (!Auth::user()->hasPermission('Tekla Files', 'Read')) {
            abort(403);
        }
        $path = storage_path('app/'.$file->file_path,$file->original_file_name);

        return response()->download($path);
    }

    public function edit(Request $request)
    {

    }

    /**
     * Remove the specified resource from storage.
     * @param TeklaFile $file
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        abort(404);
        if (!Auth::user()->hasPermission('Tekla Files', 'Delete')) {
            abort(403);
        }

        $file = TeklaFile::with('building.pieceMarks' ,'building.pieceMarks.pieces')->find($request->id); // Get tekala file will be deleted
        DB::beginTransaction();
        try{
            if($file){
                Piece::whereHas('mark', function ($q) use ($file) {
                   $q->where('building_id', $file->building_id);
                })->forceDelete();

                $file->building->pieceMarks()->delete();                  // Get pieaces marks that related with building in this tekala file and delete it

                PartListFile::whereHas('building',function($q)use($file){  //// Get File parts that related with building in this tekala file and delete it
                    $q->where('building_id',$file->building_id);
                })->delete();

                PieceMark::whereHas('building',function($q)use($file){  //// Get File parts that related with building in this tekala file and delete it
                    $q->where('building_id',$file->building_id);
                })->delete();

                // Delete the MarkParts associated with the deleted PieceMarks
                MarkPart::whereHas('mark', function ($q) use ($file) {
                    $q->where('building_id', $file->building_id);
                })->delete();

                // Delete the BuildingParts associated with the deleted MarkParts
                BuildingPart::where('building_id', $file->building_id)->delete();

                $file->delete();
                DB::commit();

                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('production::production.The deletion has been failed'),
                ],500);
            }
        }catch(\Throwable $e){
            DB::rollBack();
            Log::error($e->getMessage());
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occurred, kindly contact system admin'],
                'message'   => __('production::production.The deletion has been failed'),
            ],500);
        }
    }
}
