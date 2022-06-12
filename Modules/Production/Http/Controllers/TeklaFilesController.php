<?php

namespace Modules\Production\Http\Controllers;

use App\Imports\RowsImport;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel as Excel;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\Piece;
use Modules\Production\Entities\PieceMark;
use Modules\Production\Entities\ProfileName;
use Modules\Production\Entities\ProfileSize;
use Modules\Production\Entities\TeklaFile;
use Modules\Production\Entities\TeklaRecord;
use Modules\Production\Entities\Zone;
use Modules\Strumis\Entities\Contract;
use Illuminate\Support\Facades\Storage;
use \PhpOffice\PhpSpreadsheet\Shared\Date;

class TeklaFilesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $pageTitle  = 'AMI Assembly List Files';
        $dataFiles  = TeklaFile::with(['user','building.zone.job.contract'])->latest()->get();
        $strumisContracts = Contract::latest()->get();
//        dd($strumisContracts);
        return view('production::files.index',compact(['pageTitle','dataFiles','strumisContracts']));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {

//        return view('production::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'contract_id'       => 'required|integer|exists:Contract,ContractID',
            'zone_name'         => 'required|string|max:190',
            'building_name'     => 'required|string|max:190',
            'tekla_file'        => 'required|file|mimes:xlsx|max:1024',
            'tekla_file_notes'  => 'string|nullable'
        ]);
        $contract = Contract::find($request->contract_id);
        /*$tempFile = $request->file('tekla_file');
        $tempPath = $tempFile->getPathName();*/
        $org_file_name = $request->file('tekla_file')->getClientOriginalName();
        $filePath = $request->file('tekla_file')->store('tekla');
        if(!$filePath){
            return back()->withErrors(['error_msg'=>'Failed To Store Data File']);
        }
        $excelData = Excel::toArray(new RowsImport,$filePath,null, \Maatwebsite\Excel\Excel::XLSX);
        if((!is_array($excelData)) || count($excelData) > 1 || empty($excelData[0]) || count($excelData[0]) < 7 || count($excelData[0][0]) < 9){
            return back()->withErrors(['error_msg'=>'Wrong Structure, empty File, multiple sheets or file error found']);
        }
        $date       = Date::excelToDateTimeObject($excelData[0][1][7]);
        $project    = $excelData[0][2][1];
        if($project !== $contract->Name){
            return back()->withErrors(['error_msg'=>'Job Number Mismatch']);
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
                    (!is_float($row[5]))    ||
                    (!is_float($row[6]))
                ){
                    throw new \Exception("Incorrect fields data found at row ({$index})");
                }

                $name           = $row[0];
                $quantity       = intval($row[1]);
                $profileName    = $row[2];
                $profileSize    = $row[3];
                $length         = intval($row[4]);
                $area           = floatval($row[5]);
                $weight         = floatval($row[6]);
                $isGalvanized   = !empty($row[7]);
                $isPainted      = !empty($row[8]);
                $profile_name   = ProfileName::where('name', $profileName)->first()?:ProfileName::create([
                    'name'      => $profileName,
                    'created_by'=> auth()->id()
                ]);
                $profile_size   = ProfileSize::where('name', $profileSize)->first()?:ProfileSize::create([
                    'name'      => $profileSize,
                    'created_by'=> auth()->id()
                ]);
                $pieceMark = PieceMark::create([
                    'building_id'       => $building->id,
                    'profile_name_id'   => $profile_name->id,
                    'profile_size_id'   => $profile_size->id,
                    'name'              => $name,
                    'length'            => $length,
                    'area'              => $area,
                    'weight'            => $weight,
                    'created_by'        => auth()->id()
                ]);
                $markBarcode = preg_replace('/\s+/', '', $project).'-'.$building->id.'-'.$name;
                for($i=1;$i<=$quantity;$i++){
                    Piece::create([
                        'file_id'               => $dataFile->id,
                        'barcode'               => $markBarcode.'-'.$i,
                        'is_galvanize_required' => $isGalvanized,
                        'is_paint_required'     => $isPainted,
                        'mark_id'               => $pieceMark->id,
                        'created_by'            => auth()->id()
                    ]);
                }
                $dataFile->is_imported = true;
                $dataFile->save();
            }
            DB::commit();
            return back()->with('success_msg','Data File Has Been Uploaded Successfully');
        }catch (\Exception $e){
            DB::rollBack();
            Storage::delete($filePath);
            return back()->withErrors(['error_msg'=>'Failed To Upload Data File, '.$e->getMessage()]);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(TeklaFile $file){
        if($file->is_imported){
            abort(404);
        }
        $file->load('records');
        $pageTitle      = "Show Tekla Files Data";
        $errorsCount    = $file->records->filter(function($record){
            return (empty($record->name) || empty($record->quantity) || empty($record->profile_name) || empty($record->profile_size) || empty($record->length) || empty($record->area) || empty($record->weight));
        })->count();
            /* $file->records()->where('name','=','')
             ->orWhere('quantity'      ,'=','')
             ->orWhere('profile_name'  ,'=','')
             ->orWhere('profile_size'  ,'=','')
             ->orWhere('length'        ,'=','')
             ->orWhere('area'          ,'=','')
             ->orWhere('weight'        ,'=','')
             ->orWhere('name'          ,'=','0')
             ->orWhere('quantity'      ,'=','0')
             ->orWhere('profile_name'  ,'=','0')
             ->orWhere('profile_size'  ,'=','0')
             ->orWhere('length'        ,'=','0')
             ->orWhere('area'          ,'=','0')
             ->orWhere('weight'        ,'=','0')
            ->count();*/
        return view('production::files.show',compact(['pageTitle','file','errorsCount']));
    }


    public function downloadFile(TeklaFile $file)
    {
        $path = storage_path('app/'.$file->file_path,$file->original_file_name);

        return response()->download($path);
    }


    public function process(TeklaFile $file)
    {
        if($file->is_processed){
            abort(404);
        }
        $fileData       = [];
        $pieces_data    = [];
        $path           = storage_path('app/'.$file->file_path);
        $fp = new \SplFileObject($path);
        $fp->seek(7);
        /*
         * Read Project Data
         * */
        $row = $fp->current();
        $job_data = preg_split('/( )\\1+/', str_replace(':','',$row), null, PREG_SPLIT_NO_EMPTY);
        $job_details = explode('-',$job_data[1]);
        $job_no     = $job_details[0]??'';
        $zone       = $job_details[1]??'';
        $building   = isset($job_details[2])?implode('-',array_slice($job_details,2)):$job_details[1]??'';
        $fileData['jobNo']      = $job_no;
        $fileData['zone']       = $zone;
        $fileData['building']   = $building;
        $fp->seek(10);
        /*
         * Read Pieces Attribute
         * */
        $row = $fp->current();
        $fileData['attributes'] = sscanf($row,'%s%s%s%s%s%s%s');
        $fp->seek(12);
        $fileData['pieces'] = [];
        while(!$fp->eof()){
            $row = $fp->current();
            if(
                stripos($row,'AL SHAHIN CO. FOR METAL INDUSTRIES LTD.')===false && stripos($row,'P.O. BOX 99 RIYADH 11383, SAUDI ARABIA')===false &&
                stripos($row,'ASSEMBLY LIST')===false && stripos($row,'TEKLA STRUCTURES')===false &&
                stripos($row,'===')===false && stripos($row,'TEKLA STRUCTURES')===false &&
                stripos($row,'CLIENT')===false && stripos($row,'JOB NO')===false && stripos($row,'PROJECT')===false &&
                stripos($row,'MARK')===false && stripos($row,'QTY')===false
            ){/*$pieces_data[] = [
                    $attributes[0]=>trim(substr($row,$attributesIdxs[$attributes[0]],$attributesIdxs[$attributes[1]]-$attributesIdxs[$attributes[0]])),
                    $attributes[1]=>trim(substr($row,$attributesIdxs[$attributes[1]],$attributesIdxs[$attributes[2]]-$attributesIdxs[$attributes[1]])),
                    $attributes[2]=>trim(substr($row,$attributesIdxs[$attributes[2]],$attributesIdxs[$attributes[3]]-$attributesIdxs[$attributes[2]])),
                    $attributes[3]=>trim(substr($row,$attributesIdxs[$attributes[3]],$attributesIdxs[$attributes[4]]-$attributesIdxs[$attributes[3]])),
                    $attributes[4]=>trim(substr($row,$attributesIdxs[$attributes[4]],$attributesIdxs[$attributes[5]]-$attributesIdxs[$attributes[4]])),
                    $attributes[5]=>trim(substr($row,$attributesIdxs[$attributes[5]],$attributesIdxs[$attributes[6]]-$attributesIdxs[$attributes[5]])),
                    $attributes[6]=>trim(substr($row,$attributesIdxs[$attributes[6]]))
                ];*/
                $piece = preg_split('/( )\\1+/', $row, null, PREG_SPLIT_NO_EMPTY);
//                $piece = sscanf($row,'%s%u %[^&] %s%u%f%f');
//                dd($piece);
                if(count($piece) !== count($fileData['attributes'])){
                    $is_file_ok = false;
                    while(count($piece) < count($fileData['attributes'])){
                        $piece[] = 0;
                    }
                }
                /*$piece[1] = intval($piece[1]);
                $piece[4] = intval($piece[4]);
                $piece[5] = floatVal($piece[5]);
                $piece[6] = floatVal($piece[6]);*/

                $fileData['pieces'][] = $piece;
            }
            $fp->next();
        }

        if(count($fileData['pieces'])){
            DB::beginTransaction();
            try{
                foreach ($fileData['pieces'] as $record){
                    TeklaRecord::create([
                        'file_id'       => $file->id,
                        'name'          => trim($record[0]),
                        'quantity'      => trim($record[1]),
                        'profile_name'  => trim($record[2]),
                        'profile_size'  => trim($record[3]),
                        'length'        => trim($record[4]),
                        'area'          => trim($record[5]),
                        'weight'        => trim($record[6]),
                    ]);
                }
                $file->is_processed = true;
                $file->save();
                DB::commit();
                return redirect(route('teklaFile.show',$file->id))->with('success_msg','Data has been processed successfully');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'Failed to process data']);
            }

        }
        return back()->withErrors(['error_msg'=>'Failed to detect data records']);
    }

    public function import(TeklaFile $file)
    {
        if($file->is_imported){
            abort(404);
        }
        $file->load('records');
        $errorsCount    = $file->records->filter(function($record){
            return (empty($record->name) || empty($record->quantity) || empty($record->profile_name) || empty($record->profile_size) || empty($record->length) || empty($record->area) || empty($record->weight));
        })->count();
        if($errorsCount === 0){

            DB::beginTransaction();
            try{
                foreach ($file->records as $record){

                    $profile_name = ProfileName::where('name', $record['profile_name'])->first()?:ProfileName::create([
                        'name'      => $record['profile_name'],
                        'created_by'=> auth()->id()
                    ]);
                    $profile_size = ProfileSize::where('name', $record['profile_size'])->first()?:ProfileSize::create([
                        'name'      => $record['profile_size'],
                        'created_by'=> auth()->id()
                    ]);
                    $pieceMark = PieceMark::create([
                        'building_id'       => $file->building_id,
                        'profile_name_id'   => $profile_name->id,
                        'profile_size_id'   => $profile_size->id,
                        'name'              => $record['name'],
                        'length'            => intval($record['length']),
                        'area'              => floatval($record['area']),
                        'weight'            => floatval($record['weight']),
                        'created_by'=> auth()->id()
                    ]);
                    $quantity = intval($record['quantity']);
                    for($i=1;$i<=$quantity;$i++){
                        Piece::create([
                            'file_id' => $file->id,
                            'mark_id' => $pieceMark->id,
                            'created_by'=> auth()->id()
                        ]);
                    }
                    $record->delete();
                }
                $file->is_imported = true;
                $file->save();
                DB::commit();
                return redirect(route('teklaFile.index'))->with('success_msg','Data has been imported successfully');
            }catch (Exception $e){
                DB::rollBack();
                return back()->withErrors(['error_msg'=>'Failed to import data']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'Kindly fix wrong records to be able to import data']);
        }

    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('production::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy(TeklaFile $file)
    {
        if(!$file->is_processed){
            if($file->delete()){
                return back()->with('success_msg','تمت عملية حذف الملف بنجاح');
            }else{
                return back()->withErrors(['error_msg'=>'فشلت عملية حذف ملف البيانات']);
            }
        }else{
            return back()->withErrors(['error_msg'=>'لا يمكن حذف الملف المورد']);
        }
    }
}
