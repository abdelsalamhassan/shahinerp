<?php

namespace Modules\Urgent\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{

    protected $xmlHeader ;

    protected $xmlFooter ;


    public function __construct()
    {
        $this->xmlHeader = '<?xml version="1.0" encoding="utf-8" standalone="yes"?>'."\n".
        '<DATAPACKET Version="2.0">'."\n".
        '<METADATA>'."\n".
        '<FIELDS>'."\n".
        '<FIELD FieldName="Pin" DisplayLabel="Pin" FieldType="String" FieldClass="TField"/>'."\n".
        '<FIELD FieldName="sTime" DisplayLabel="sTime" FieldType="DateTime" FieldClass="TField"/>'."\n".
        '<FIELD FieldName="MachineName" DisplayLabel="MachineName" FieldType="String" FieldClass="TField"/>'."\n".
        '<FIELD FieldName="checktype" DisplayLabel="checktype" FieldType="String" FieldClass="TField"/>'."\n".
        '<FIELD FieldName="sensorid" DisplayLabel="sensorid" FieldType="String" FieldClass="TField"/>'."\n".
        '<FIELD FieldName="sDate" DisplayLabel="sDate" FieldType="Date" FieldClass="TField"/>'."\n".
        '</FIELDS>'."\n".
        '</METADATA>'."\n".
        '<ROWDATA>'."\n" ;

        $this->xmlFooter  ="</ROWDATA>"."\n"."</DATAPACKET>";

    }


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
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'file' => 'required|file|mimes:xml|max:17408',
        ]);
        if ($validator->fails()){
            return \response()->json(['error'=>$validator->errors()->first()],422);
        }
        $xmlFile = $request->file->storeAs('public/attendancePool',$request->file->getClientOriginalName());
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
        $collection     =  collect($attendanceData);

        if($request->start_date && $request->end_date && strtotime($request->start_date) < strtotime($request->end_date)){
            $collection = $collection->filter(function ($value, $key)use($request){
                $date= \DateTime::createFromFormat('d/m/Y',$value->date)->format('Y-m-d');
                return strtotime($date) >= strtotime($request->start_date) && strtotime($date) <= strtotime($request->end_date);
            });
        }
        if($collection->count()>0) {
            return $collection->downloadExcel(
                date('d') . date('M') . date('Y') . '.xlsx',
                $writerType = null,
                $headings = true
            );
        }else{
            return back()->withErrors(['error_message'=>'No Data Matches selected dates']);
        }
    }  /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
    */
    public function exportXML(Request $request)
    {
        $request->validate([
            'jsonFile' => 'required|string',
        ]);
        $attendanceData = json_decode(Storage::get('public/attendance/'.$request->jsonFile));
        $collection     =  collect($attendanceData);

        if($request->start_date && $request->end_date && strtotime($request->start_date) < strtotime($request->end_date)){
            $collection = $collection->filter(function ($value, $key)use($request){
                $date= \DateTime::createFromFormat('d/m/Y',$value->date)->format('Y-m-d');
                return strtotime($date) >= strtotime($request->start_date) && strtotime($date) <= strtotime($request->end_date);
            });
        }
        if($collection->count()>0) {
            $root = '<?xml version="1.0" encoding="utf-8" standalone="yes"?>'."\n".
                '<DATAPACKET Version="2.0">'."\n".
                '<METADATA>'."\n".
                '<FIELDS>'."\n".
                '<FIELD FieldName="Pin" DisplayLabel="Pin" FieldType="String" FieldClass="TField"/>'."\n".
                '<FIELD FieldName="sTime" DisplayLabel="sTime" FieldType="DateTime" FieldClass="TField"/>'."\n".
                '<FIELD FieldName="MachineName" DisplayLabel="MachineName" FieldType="String" FieldClass="TField"/>'."\n".
                '<FIELD FieldName="checktype" DisplayLabel="checktype" FieldType="String" FieldClass="TField"/>'."\n".
                '<FIELD FieldName="sensorid" DisplayLabel="sensorid" FieldType="String" FieldClass="TField"/>'."\n".
                '<FIELD FieldName="sDate" DisplayLabel="sDate" FieldType="Date" FieldClass="TField"/>'."\n".
                '</FIELDS>'."\n".
                '</METADATA>'."\n".
                "</DATAPACKET>";
            $xml = new \SimpleXMLElement($root);

                $xmlRowData = $xml->addChild('ROWDATA');
            foreach ($collection as $row) {
                $xmlRow = $xmlRowData->addChild('ROW');
                $xmlRow->addAttribute("Pin",$row->pin);
                $xmlRow->addAttribute("sTime",$row->time);
                $xmlRow->addAttribute("MachineName",$row->machine);
                $xmlRow->addAttribute("checktype",$row->type);
                $xmlRow->addAttribute("sensorid",$row->sensor);
                $xmlRow->addAttribute("sDate",$row->date);
            }
            $doc = new \DOMDocument();

            $doc->preserveWhiteSpace = false;
            $doc->formatOutput = true;

            $doc->loadXML($xml->asXML());

            return response()->make($doc->saveXML(),200)
            ->header('Content-Type', 'text/xml')
            ->header('Cache-Control', 'public')
            ->header('Content-Description', 'File Transfer')
            ->header('Content-Disposition', 'attachment; filename=attendance.xml')
            ->header('Content-Transfer-Encoding', 'binary');

        }else{
            return back()->withErrors(['error_message'=>'No Data Matches selected dates']);
        }
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function csvFile()
    {
        if (file_exists('data.csv')) {
            $file = fopen('data.csv', 'r');
            $rows = [];
            while (($line = fgetcsv($file)) !== FALSE) {
                list($Pin, $sDate, $MachineName, $checktype, $sensorid, $sTime) = $line;
                array_push($rows,
                    (object)[
                        "Pin" => $Pin,
                        "sTime" => $sTime,
                        "MachineName" => $MachineName,
                        "checktype" => $checktype,
                        "sensorid" => $sensorid,
                        "sDate" => $sDate
                    ]);
            };
            fclose($file);
            $data = fopen("RowData.xml", "w");
            fwrite($data, $this->xmlHeader);
            foreach($rows as $row){
                $txt = '<ROW Pin="'.$row->Pin.'" sTime="'.$row->sTime.'" MachineName="RNR-Sulay" checktype="I" sensorid="'.$row->sensorid.'" sDate="'.$row->sDate.'"/>'."\n";
                fwrite($data, $txt);
            }

            fwrite($data, $this->xmlFooter);
            fclose($data);
        };
        return response()->json(200);
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function datFile()
    {
        if (file_exists('data.dat')) {
            $file = fopen('data.dat', 'r');
            $rows = [];
            while (($line = fgets($file)) !== FALSE) {

            list($Pin, $dateTime, $MachineName, $checktype, $sensorid) = explode("\t", $line);
            array_push($rows,
                (object)[
                    "Pin" => intVal($Pin),
                    "sTime" => date('H:i',strtotime($dateTime)),
                    "MachineName" => $MachineName,
                    "checktype" => $checktype,
                    "sensorid" => $sensorid,
                    "sDate" => date('d/m/Y',strtotime($dateTime)),
                ]);

        };
        fclose($file);
        $data = fopen("RowDat.xml", "w");
        fwrite($data, $this->xmlHeader);
        foreach($rows as $row){
            $txt = '<ROW Pin="'.$row->Pin.'" sTime="'.$row->sTime.'" MachineName="RNR-Sulay" checktype="I" sensorid="'.$row->sensorid.'" sDate="'.$row->sDate.'"/>'."\n";
            fwrite($data, $txt);
        }
        fwrite($data, $this->xmlFooter);
        fclose($data);
        return response()->json(200);
    };
        return response()->json(200);
    }




}
