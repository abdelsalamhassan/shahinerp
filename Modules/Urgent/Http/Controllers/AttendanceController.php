<?php

namespace Modules\Urgent\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        
        $jsonFiles = File::allFiles(storage_path('app/public/attendance'));
        $attendanceFiles = File::allFiles(storage_path('app/public/attendancePool'));
        $pageTitle = 'Import Punch Files';
        
        return view('urgent::attendance.index',compact('jsonFiles','attendanceFiles','pageTitle'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('urgent::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xml|max:4096',
        ]);
        $xmlFile = $request->file->store('public/attendancePool');
        return response()->json(200);
        
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
    */
    public function processing(Request $request)
    {
        $path = storage_path('app/public/attendancePool');
        $files = File::allFiles($path);
        $array=[];
        foreach($files as $file)
        {
            $json = simplexml_load_string(file_get_contents($file));
            foreach ($json->ROWDATA[0] as $row){
                $array[] = (object)[
                    "pin"    => preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row["Pin"]),
                    "time"   => preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row["sTime"]),
                    "date"   => preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row["sDate"]) ,
                    "machine"=> preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row["MachineName"]),
                    "type"   => preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row["checktype"]),
                    "sensor" => preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row["sensorid"]),
                ];
            }
            unlink($file->getRealPath());
        }
        Storage::put('public/attendance/'.date('d').date('M').date('Y').'.json',  json_encode($array));
        return back(); 
    }

     /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
    */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'jsonFile' => 'required|string',
        ]);
        $attendanceData = json_decode(Storage::get('public/attendance/'.$request->jsonFile));
        return collect($attendanceData)->downloadExcel(
            date('d').date('M').date('Y').'.xlsx',
            $writerType = null,
            $headings = true
        );
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('urgent::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        return view('urgent::edit');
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
