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

Route::prefix('production')->middleware(['auth','isActive'])->group(function() {
    Route::get('/', 'ProductionController@index');

    /*Vehicles Types*/
    //<editor-fold>
    Route::get('jobs','JobsController@index');
//    Route::post('VehicleTypes','VehicleTypeController@store');
//    Route::get('VehicleTypes/{vehicleType}/edit','VehicleTypeController@edit');
//    Route::put('VehicleTypes/{vehicleType}','VehicleTypeController@update');
    //Route::delete('VehicleTypes/{vehicleType}','VehicleTypeController@destroy');
    //</editor-fold>


    /*Tekla Files*/
    //<editor-fold>
    Route::get('/teklaFiles', 'TeklaFilesController@index');
    Route::post('/teklaFiles', 'TeklaFilesController@store');
    Route::get('/teklaFiles/{file}', 'TeklaFilesController@show')->name('teklaFile.show');
    Route::post('/teklaFiles/{file}', 'TeklaFilesController@process')->name('teklaFile.process');
    Route::post('/teklaFiles/{file}/import', 'TeklaFilesController@import')->name('teklaFile.import');
    Route::delete('teklaFiles/{file}','TeklaFilesController@destroy')->name('teklaFile.delete');


    Route::get('/teklaRecord/{record}/edit', 'TeklaRecordsController@edit')->name('teklaRecord.edit');
    Route::put('/teklaRecord/{record}', 'TeklaRecordsController@update')->name('teklaRecord.update');
    //</editor-fold>
});
