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

    Route::get('attendance', 'AttendanceController@index');
    Route::post('attendance', 'AttendanceController@store');
    Route::post('processing', 'AttendanceController@processing');
    Route::post('export_excel', 'AttendanceController@exportExcel');
    Route::get('attendanc/excel' , 'CoronaVacationController@downloadAttachement');

    Route::get('test/attendance', function(){
        
        // return collect($array)->downloadExcel(
        //     date('M').date('Y').'.xlsx',
        //     $writerType = null,
        //     $headings = true
        // );
    });


});
