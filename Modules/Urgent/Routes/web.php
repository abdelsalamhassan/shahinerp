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

});
