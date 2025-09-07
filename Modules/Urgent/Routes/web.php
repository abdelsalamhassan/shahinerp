<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;
use Modules\Urgent\Http\Controllers\AttendanceDataController;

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


    Route::get('/attendTable', function () {
        return redirect()->route('attendance.upload');
    });
    Route::prefix('attend')->group(function () {
        //Route::get('/upload', [\App\Http\Controllers\AttendanceDataController22::class, 'uploadForm'])->name('attendance.upload');
        //Route::match(['get', 'post'], '/upload', [AttendanceDataController::class, 'uploadForm'])->name('attendance.upload');
        Route::post('/process', [AttendanceDataController::class, 'process'])->name('attendance.process');
        // ... keep your existing routes
        Route::get('/', [AttendanceDataController::class, 'index'])->name('attendance.index');
        Route::post('/import', [AttendanceDataController::class, 'import'])->name('attendance.import');
        Route::get('/export', [AttendanceDataController::class, 'export'])->name('attendance.export');

        Route::get('/pin-summary/$searchPin', [AttendanceDataController::class, 'pinSummary'])->name('pinTable.summary');
       // Route::get('/pin-summary', [AttendanceDataController::class, 'pinSummary'])->name('pinTable.summary');
        Route::get('/pin-summary/export', [AttendanceDataController::class, 'exportPinSummary'])->name('pinTable.summary.export');
    });
});



