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

Route::prefix('einvoice')->middleware(['auth','isActive'])->group(function() {
    Route::get('/', 'EinvoiceController@index');


    /*Vehicles Types*/
    //<editor-fold>
    Route::get('Companies','VehicleTypeController@index');
//    Route::post('VehicleTypes','VehicleTypeController@store');
//    Route::get('VehicleTypes/{vehicleType}/edit','VehicleTypeController@edit');
//    Route::put('VehicleTypes/{vehicleType}','VehicleTypeController@update');
    //Route::delete('VehicleTypes/{vehicleType}','VehicleTypeController@destroy');
    //</editor-fold>
});
