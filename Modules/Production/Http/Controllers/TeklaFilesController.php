<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Modules\Production\Entities\TeklaFile;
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
        $dataFiles  = TeklaFile::latest()->get();
//        $strumisContracts = Contract::latest()->limit(50)->get();
//        dd($strumisContracts);
        return view('production::files.index',compact(['pageTitle','dataFiles']));//,'strumisContracts'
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
            'tekla_file'        => 'required|file|max:1024',
            'tekla_file_notes'  => 'string|nullable'
        ]);

        $filePath = $request->file('tekla_file')->store('tekla');

        if(!$filePath){
            return back()->withErrors(['error_msg'=>'Failed To Store Data File']);
        }
        $dataFile = new TeklaFile([
            'original_file_name'=> $request->file('tekla_file')->getClientOriginalName(),
            'file_path'         => $filePath,
            'notes'             => $request->tekla_file_notes,
            'created_by'        => Auth::user()->id
        ]);
        if($dataFile->save()){
            return back()->with('success_msg','Data File Has Been Uploaded Successfully');
        }else{
            return back()->withErrors(['error_msg'=>'Failed To Upload Data File']);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $fileData = [];
        $project_data   = [];
        $pieces_data    = [];
        $attributes     = [];
        $attributesIdxs = [];
        echo '<pre>';
        //tekla/xjFiMhpubLODtuv9lYhZG3cUDQPCL71l9vLErjyj.txt
//        $path =  storage_path('app/tekla/xjFiMhpubLODtuv9lYhZG3cUDQPCL71l9vLErjyj.txt');
        $path =  storage_path('app/tekla/CJHWGgHtT3ZGt66I2ss9Yo0mjar3DoZhloZH0HPa.txt');
        $fp = new \SplFileObject($path);
        $fp->seek(7);
        /*
         * Read Project Data
         * */
        $row = $fp->current();
        $job_data = preg_split('/( )\\1+/', str_replace(':','',$row), null, PREG_SPLIT_NO_EMPTY);
        $job_details = explode('-',$job_data[1]);
        $job_no     = isset($job_details[0])??'';
        $zone       = isset($job_details[1])??'';
        $building   = isset($job_details[2])?implode('-',array_slice($job_details,2)):$job_details[1]??'';
        $fileData['jobNo']      = $job_no;
        $fileData['zone']       = $zone;
        $fileData['building']   = $building;
        $fp->seek(10);
        /*
         * Read Pieces Attribute
         * */
        $row = $fp->current();
        $attributes = sscanf($row,'%s%s%s%s%s%s%s');
        foreach ($attributes as $attribute){
            $attributesIdxs[$attribute] = strpos($row,$attribute);
        }
        $fp->seek(12);
//        dd($attributes,$attributesIdxs);
        while(!$fp->eof()){
            $row = $fp->current();
            if(
                stripos($row,'AL SHAHIN CO. FOR METAL INDUSTRIES LTD.')===false && stripos($row,'P.O. BOX 99 RIYADH 11383, SAUDI ARABIA')===false &&
                stripos($row,'ASSEMBLY LIST')===false && stripos($row,'TEKLA STRUCTURES')===false &&
                stripos($row,'===')===false && stripos($row,'TEKLA STRUCTURES')===false &&
                stripos($row,'CLIENT')===false && stripos($row,'JOB NO')===false && stripos($row,'PROJECT')===false &&
                stripos($row,'MARK')===false && stripos($row,'QTY')===false
            ){
                //Read Piece Data
                /*$pieces_data[] = [
                    $attributes[0]=>trim(substr($row,$attributesIdxs[$attributes[0]],$attributesIdxs[$attributes[1]]-$attributesIdxs[$attributes[0]])),
                    $attributes[1]=>trim(substr($row,$attributesIdxs[$attributes[1]],$attributesIdxs[$attributes[2]]-$attributesIdxs[$attributes[1]])),
                    $attributes[2]=>trim(substr($row,$attributesIdxs[$attributes[2]],$attributesIdxs[$attributes[3]]-$attributesIdxs[$attributes[2]])),
                    $attributes[3]=>trim(substr($row,$attributesIdxs[$attributes[3]],$attributesIdxs[$attributes[4]]-$attributesIdxs[$attributes[3]])),
                    $attributes[4]=>trim(substr($row,$attributesIdxs[$attributes[4]],$attributesIdxs[$attributes[5]]-$attributesIdxs[$attributes[4]])),
                    $attributes[5]=>trim(substr($row,$attributesIdxs[$attributes[5]],$attributesIdxs[$attributes[6]]-$attributesIdxs[$attributes[5]])),
                    $attributes[6]=>trim(substr($row,$attributesIdxs[$attributes[6]]))
                ];*/
                $pieces_data [] = preg_split('/( )\\1+/', $row, null, PREG_SPLIT_NO_EMPTY);//sscanf($row,'%s%u%s%s%u%f%f');

            }
            $fp->next();
        }
        print_r($pieces_data);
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
