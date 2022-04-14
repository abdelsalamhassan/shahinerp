<?php

namespace Modules\Production\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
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
        $strumisContracts = Contract::latest()->limit(50)->get();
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
        /*$request->validate([
            'vehicles_data_file_type'   => 'required|string|in:values,dates,weights',
            'vehicles_data_file'        => 'required|file|mimes:xls,xlsx|max:2048',
            'vehicles_data_notes'       => 'string|nullable'
        ]);*/
        $filePath = $request->file('tekla_file')->store('tekla');
        dd($filePath);
        /*$dataFile = new VehiclesDataFile([
            'original_file_name'        => $request->file('vehicles_data_file')->getClientOriginalName(),
            'vehicles_data_file_type'   => $request->vehicles_data_file_type,
            'vehicles_data_file'        => $filePath,
            'vehicles_data_notes'       => $request->vehicles_data_notes,
            'added_by'                  => Auth::user()->id
        ]);
        if($dataFile->save()){
            return back()->with('success_msg','تمت عملية رفع الملف بنجاح');
        }else{
            return back()->withErrors(['error_msg'=>'فشلت عملية رفع ملف البيانات']);
        }*/
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        $project_data   = [];
        $pieces_data    = [];
        $attributes     = [];
        $attributesIdxs = [];
        echo '<pre>';
        //tekla/xjFiMhpubLODtuv9lYhZG3cUDQPCL71l9vLErjyj.txt
        $path =  storage_path('app/tekla/xjFiMhpubLODtuv9lYhZG3cUDQPCL71l9vLErjyj.txt');
        $fp = new \SplFileObject($path);
        $fp->seek(6);
        /*
         * Read Project Data
         * */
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
                stripos($row,'===')===false && stripos($row,'TEKLA STRUCTURES')===false &&
                stripos($row,'CLIENT')===false && stripos($row,'JOB NO')===false && stripos($row,'PROJECT')===false &&
                stripos($row,'MARK')===false && stripos($row,'QTY')===false
            ){
                //Read Piece Data
                $pieces_data[] = [
                    $attributes[0]=>trim(substr($row,$attributesIdxs[$attributes[0]],$attributesIdxs[$attributes[1]]-$attributesIdxs[$attributes[0]])),
                    $attributes[1]=>trim(substr($row,$attributesIdxs[$attributes[1]],$attributesIdxs[$attributes[2]]-$attributesIdxs[$attributes[1]])),
                    $attributes[2]=>trim(substr($row,$attributesIdxs[$attributes[2]],$attributesIdxs[$attributes[3]]-$attributesIdxs[$attributes[2]])),
                    $attributes[3]=>trim(substr($row,$attributesIdxs[$attributes[3]],$attributesIdxs[$attributes[4]]-$attributesIdxs[$attributes[3]])),
                    $attributes[4]=>trim(substr($row,$attributesIdxs[$attributes[4]],$attributesIdxs[$attributes[5]]-$attributesIdxs[$attributes[4]])),
                    $attributes[5]=>trim(substr($row,$attributesIdxs[$attributes[5]],$attributesIdxs[$attributes[6]]-$attributesIdxs[$attributes[5]])),
                    $attributes[6]=>trim(substr($row,$attributesIdxs[$attributes[6]]))
                ];

            }
            $fp->next();
        }
        dd($pieces_data);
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
    public function destroy($id)
    {
        //
    }
}
