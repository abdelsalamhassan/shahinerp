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

    Route::middleware(['auth', 'isActive'])->group(function(){
        Route::get('downloadExcel' , 'CoronaVacationController@reportExcel');
        Route::get('attendance', 'AttendanceController@index');
        Route::post('attendance', 'AttendanceController@store');
        Route::post('processing', 'AttendanceController@processing');
        Route::post('export_excel', 'AttendanceController@exportExcel');
        Route::post('export_xml', 'AttendanceController@exportXML');
        Route::get('csv', 'AttendanceController@csvFile');
        Route::get('dat', 'AttendanceController@datFile');
        Route::get('attendanc/excel' , 'CoronaVacationController@downloadAttachement');
    });
});

