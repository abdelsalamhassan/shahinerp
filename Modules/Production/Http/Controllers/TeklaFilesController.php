<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Modules\Production\Entities\Building;
use Modules\Production\Entities\Job;
use Modules\Production\Entities\TeklaFile;
use Modules\Production\Entities\TeklaRecord;
use Modules\Production\Entities\Zone;
use Modules\Strumis\Entities\Contract;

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
//        dd($request->file('tekla_file'));
        $request->validate([
            'contract_id'       => 'required|integer|exists:Contract,ContractID',
            'zone_name'         => 'required|string|max:190',
            'building_name'     => 'required|string|max:190',
            'tekla_file'        => 'required|file|max:1024',
            'tekla_file_notes'  => 'string|nullable'
        ]);

        $filePath = $request->file('tekla_file')->store('tekla');

        if(!$filePath){
            return back()->withErrors(['error_msg'=>'Failed To Store Data File']);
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
            $dataFile = new TeklaFile([
                'building_id'       => $building->id,
                'original_file_name'=> $request->file('tekla_file')->getClientOriginalName(),
                'file_path'         => $filePath,
                'notes'             => $request->tekla_file_notes,
                'created_by'        => auth()->id()
            ]);
            $dataFile->save();
            DB::commit();
            return back()->with('success_msg','Data File Has Been Uploaded Successfully');
        }catch (Exception $e){
            DB::rollBack();
            return back()->withErrors(['error_msg'=>'Failed To Upload Data File']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show(TeklaFile $file){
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

    public function process(TeklaFile $file)
    {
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
