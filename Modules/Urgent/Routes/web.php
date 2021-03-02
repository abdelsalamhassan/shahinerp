<?php

use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('urgent')->group(function() {

    //-------------   Urgent   ----------------//
    Route::get('/', 'CoronaVacationController@index')->name('urgentHome')->middleware(['auth','isActive']);
    Route::resource('/corona','CoronaVacationController');
    Route::put('/corona/hrAproval/{viruse}','CoronaVacationController@hrAproval');


    Route::get('downloadExcel' , 'CoronaVacationController@reportExcel');

    Route::get('attendance', 'AttendanceCollectionController@index');
    Route::post('attendance', 'AttendanceCollectionController@store');
    Route::post('attendanceData', 'AttendanceCollectionController@upload');
   // Route::get('downloadAttachement' , 'CoronaVacationController@downloadAttachement');

   Route::get('test/attendance', function(){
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
    dd($array);
    // Storage::put(date('M').date('Y').'.json',json_encode($array))->store('public/attendance');
    Storage::disk('public/attendance')->put(date('M').date('Y').'.json', json_encode($array));

    return "true"; 
    // return collect($array)->downloadExcel(
    //     date('M').date('Y').'.xlsx',
    //     $writerType = null,
    //     $headings = true
    // );
   });


});
