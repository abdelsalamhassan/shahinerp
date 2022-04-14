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
        echo '<pre>';
        //tekla/xjFiMhpubLODtuv9lYhZG3cUDQPCL71l9vLErjyj.txt
        $path =  storage_path('app/tekla/xjFiMhpubLODtuv9lYhZG3cUDQPCL71l9vLErjyj.txt');
        $fp = new \SplFileObject($path);
        $fp->seek(10);
//        echo $fp->ftell()." : ".$fp->current();

        $row = $fp->current();
        echo $row;
        $data = sscanf($row,'%s%s%s%s%s%s%s');
//        $data = sscanf($row,'%s%u%s%s%u%f%f');
        print_r($data);
        /*while(!$fp->eof()){
            $row = $fp->current();
            echo $row;
//            $exploded = explode('\t',$row);
//            print_r($exploded);
            $fp->next();
        }*/
        dd($fp);
        $fp = fopen($path,'r') or die ("can't open file");
        dd($fp);
        while ($s = fgets($fp,1024)) {
//            echo $s;
//            echo '<br />';
            // an associative array with keys "title", "author", and "publication_year"
            $fields = unpack('A25MARK/A14QTY./A4NAME',$s);
            print_r($fields);
            // a function to do something with the fields
//            process_fields($fields);
        }
        fclose($fp) or die("can't close file");

//        return view('production::show');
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
