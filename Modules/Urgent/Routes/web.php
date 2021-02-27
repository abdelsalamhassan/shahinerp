<?php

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
    $xml = File::allFiles($path);
    $array=[];
    $var = '@attributes';
    foreach($xml as $file)
    {
        $json = simplexml_load_string(file_get_contents($file));
        foreach ($json->ROWDATA[0] as $row){
            // return response($row["sTime"]);
            dd(($row));
           array_push( $array , [
                "pin"=>json_decode($row["Pin"]),
                "time"=>($row["sTime"]),
                "date"=>json_decode($row["sDate"]),
                "machine"=>($row["MachineName"]),
                "punchType"=>json_decode($row["checktype"]),
                "sensorID"=>json_decode($row["sensorid"]),
            ]);
        } 
    } 
    return response($array);
   });


});
