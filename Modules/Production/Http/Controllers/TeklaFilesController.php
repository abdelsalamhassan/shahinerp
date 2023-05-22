<?php

namespace Modules\Production\Http\Controllers;

use App\Imports\RowsImport;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel as Excel;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\length;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Entities\TeklaFile;
use Modules\Production\Entities\TeklaRecord;
use Modules\Production\Entities\Zone;
use Modules\Strumis\Entities\Contract;
use Illuminate\Support\Facades\Storage;
use Modules\Production\Http\Requests\TeklaFileRequest;
use \PhpOffice\PhpSpreadsheet\Shared\Date;
use Yajra\DataTables\Facades\DataTables;

class TeklaFilesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('Tekla Files', 'Read') && !Auth::user()->hasPermission('Tekla Files', 'Create')) {
            abort(403);
        }
        $pageTitle  = 'AMI Assembly List Files';
        $dataFiles  = TeklaFile::with(['user','building.zone.job.contract', 'building.zone' , 'building'])->latest()->get();
        $strumisContracts = Contract::latest()->get();
        if(request()->ajax()){
            return DataTables::of($dataFiles)
                ->addColumn('tbl_options' , function ($dataFile){
                    return'
                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm edit_file_btn" >
                        <i class="fa fa-pencil"></i> </button>
                        '.'
                        <a href= "'."{{route('teklaFiles.download',$dataFile->id)}}".'" class="btn btn-primary btn-icon-anim btn-square btn-xsm" >
                        <i class="fa fa-download"></i>
                         </a>
                        '.'
                        <form class="inline-block frm_del_vClassification"   method="post"
                                action="'."{{route('teklaFile.delete',$dataFile->id)}}".'" >'
                        .csrf_field()
                        .method_field('delete').'
                            <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm deleteFile">
                             <i class="fa fa-trash"></i>
                            </button>
                            </form>'
                        ;
                })
               ->editColumn('import_status' , function($dataFile){
                return ($dataFile->is_imported)?'<i class="fa fa-lg  fa-check-circle text-success"></i>':'<i class="fa fa-lg fa-times-circle text-danger"></i>';
               })
                // ->editColumn('company.name_ar', function($policy)use($lang){
                //     return $lang=='en'?$policy->company->name_en:$policy->company->name_ar;
                // })
                ->rawColumns(['tbl_options' , 'import_status'])
                ->addIndexColumn()
                ->make(true);
        }
        return view('production::files.index',compact(['pageTitle','dataFiles','strumisContracts']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(TeklaFileRequest $request)
    {

        if (!Auth::user()->hasPermission('Tekla Files', 'Create')) {
            abort(403);
        }
        // $request->validate([
        //     'contract_id'       => 'required|integer|exists:Contract,ContractID',
        //     'zone_name'         => 'required|string|max:190',
        //     'building_name'     => 'required|string|max:190',
        //     'tekla_file'        => 'required|file|mimes:xlsx|max:1024',
        //     'tekla_file_notes'  => 'string|nullable'
        // ]);
        $contract = Contract::find($request->contract_id);
        $org_file_name = $request->file('tekla_file')->getClientOriginalName();
        $filePath = $request->file('tekla_file')->store('tekla');

        if(!$filePath){
            //return back()->withErrors(['error_msg'=>'Failed To Store Data File']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Failed To Store Data File',
            ],500);
        }
        $excelData = Excel::toArray(new RowsImport,$filePath,null, \Maatwebsite\Excel\Excel::XLSX);
        if((!is_array($excelData)) || count($excelData) > 1 || empty($excelData[0]) || count($excelData[0]) < 7 || count($excelData[0][0]) < 9){
            //return back()->withErrors(['error_msg'=>'Wrong Structure, empty File, multiple sheets or file error found']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Wrong Structure, empty File, multiple sheets or file error found',
            ],500);
        }
        $date       = Date::excelToDateTimeObject($excelData[0][1][7]);
        $project    = $excelData[0][2][1];
        if($project !== $contract->Name){
            //return back()->withErrors(['error_msg'=>'Job Number Mismatch']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الاضافه'],
                'message'   => 'Job Number Mismatch',
            ],500);
        }

        DB::beginTransaction();
        try{
            $job = Job::where('project_id', $request->contract_id)->first()?:Job::create([
                'project_id'    => $request->contract_id,
                'created_by'    => auth()->id(),
            ]);


            $zone = Zone::where([
                ['job_id', '=', $job->id],
                ['name'  , '=', $request->zone_name],
            ])->first()?:Zone::create([
                'job_id'        => $job->id,
                'name'          => $request->zone_name,
                'created_by'    => auth()->id()
            ]);

            $building = Building::where([
                ['zone_id', '=', $zone->id],
                ['name'   , '=', $request->building_name],
            ])->first()?:Building::create([
                'zone_id'       => $zone->id,
                'name'          => $request->building_name,
                'created_by'    => auth()->id()
            ]);

            $fileExists = TeklaFile::where('building_id',$building->id)->latest()->first();
            if($fileExists){
                throw new \Exception("Building assembly list has been uploaded before");
            }
            $dataFile = new TeklaFile([
                'building_id'       => $building->id,
                'original_file_name'=> $org_file_name,
                'file_path'         => $filePath,
                'notes'             => $request->tekla_file_notes,
                'created_by'        => auth()->id()
            ]);

            $dataFile->save();
            for($index = 5;$index < count($excelData[0])-1;$index++){
                $row = $excelData[0][$index];
                if(empty($row)){
                    throw new \Exception("Empty data rows found at row ({$index})");
                }
                if(empty($row[0]) || empty($row[1]) || empty($row[2]) || empty($row[3]) || empty($row[4]) || empty($row[5]) || empty($row[6])){
                    throw new \Exception("Empty row fields found at row ({$index})");
                }
                if(
                    (!is_string($row[0]))   ||
                    (!is_integer($row[1]))  ||
                    (!is_string($row[2]))   ||
                    (!is_string($row[3]))   ||
                    (!is_integer($row[4]))  ||
                    (!is_float($row[5]) && !is_integer($row[5]))    ||
                    (!is_float($row[6]) && !is_integer($row[6]))
                ){
                    throw new \Exception("Incorrect fields data found at row ({$index})");
                }
                $name           = $row[0];
                $quantity       = intval($row[1]);
                $profileName    = $row[2];
                $profileSize    = $row[3];
                $lengthVal  = intval($row[4]);
                $area           = floatval($row[5]);
                $weight         = floatval($row[6]);
                $isPainted      = !empty($row[7]);
                $isGalvanized   = !empty($row[8]);
                $isPreGalvanized = !empty($row[9]);
                $isFitUp        = !empty($row[10]);


                $profile_name   = ProfileName::where('name', $profileName)->first()?:ProfileName::create([
                    'name'      => $profileName,
                    'created_by'=> auth()->id()
                ]);
                $profile_size   = ProfileSize::where('name', $profileSize)->first()?:ProfileSize::create([
                    'name'      => $profileSize,
                    'created_by'=> auth()->id()
                ]);
                $length         = Length::where('value', $lengthVal)->first()?:Length::create([
                    'value'     => $lengthVal,
                    'created_by'=> auth()->id()
                ]);
                $pieceMark = PieceMark::create([
                    'building_id'       => $building->id,
                    'profile_name_id'   => $profile_name->id,
                    'profile_size_id'   => $profile_size->id,
                    'name'              => $name,
                    'length_id'         => $length->id,
                    'area'              => $area,
                    'weight'            => $weight,
                    'is_preGalvanized'  => $isPreGalvanized,
                    'is_galvanized'     => $isGalvanized,
                    'is_painted'        => $isPainted,
                    'is_fitup'          => $isFitUp,
                    'created_by'        => auth()->id()
                ]);

                for($i=1;$i<=$quantity;$i++){
                    $nextID = Piece::max('id')+1;
                    Piece::create([
                        'file_id'       => $dataFile->id,
                        'barcode'       => 'PM'.str_pad($nextID,10,'0',STR_PAD_LEFT),
                        'mark_id'       => $pieceMark->id,
                        'created_by'    => auth()->id()
                    ]);
                }
                $dataFile->is_imported = true;
                $dataFile->save();
            }

            DB::commit();
           // return back()->with('success_msg','Data File Has Been Uploaded Successfully');
            return response()->json([
                'success'   => true,
                'status'    => 200,
                'errors'    => [],
                'message'   => __('production::production.Record has been added successfully'),
            ],200);
        }catch (\Exception $e){
            DB::rollBack();
            Storage::delete($filePath);
            Log::error($e->getMessage());
           // return back()->withErrors(['error_msg'=>'Failed To Upload Data File']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['Unexpected error occured, kindly contact system admin'],
                'message'   => __('production::production.Adding has been failed'),
            ],500);
        }
    }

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
        $file = TeklaFile::find($request->id);
        $file->load('user','building.zone.job.contract', 'building.zone' , 'building');
        return response()->json($file);
    }

    /**
     * Remove the specified resource from storage.
     * @param TeklaFile $file
     * @return Response
     */
    public function destroy(TeklaFile $file)
    {
        if (!Auth::user()->hasPermission('Tekla Files', 'Delete')) {
            abort(403);
        }
        if(!$file->is_processed){
            if($file->delete()){
               // return back()->with('success_msg','تمت عملية حذف الملف بنجاح');
                return response()->json([
                    'success'   => true,
                    'status'    => 200,
                    'errors'    => [],
                    'message'   =>  __('production::production.Record has been deleted successfully'),
                ],200);
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف ملف البيانات']);
                return response()->json([
                    'success'   => false,
                    'status'    => 500,
                    'errors'    => ['فشلت عملية الحذف'],
                    'message'   => __('production::production.The deletion has been failed'),
                ],500);
            }
        }else{
            //return back()->withErrors(['error_msg'=>'لا يمكن حذف الملف المورد']);
            return response()->json([
                'success'   => false,
                'status'    => 500,
                'errors'    => ['فشلت عملية الحذف'],
                'message'   => __('production::production.The deletion has been failed'),
            ],500);
        }
    }
}