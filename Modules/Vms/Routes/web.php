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

Route::prefix('vms')->middleware('auth')->group(function() {
    Route::get('/', 'VmsController@index')->name('vmsHome');
	Route::get('countries','CountriesController@index');
	Route::resource('cars','CarsController');

	/*Vehicles Types*/
	Route::get('VehicleTypes','VehicleTypeController@index');
	Route::post('VehicleTypes','VehicleTypeController@store');
    Route::get('VehicleTypes/{vehicleType}/edit','VehicleTypeController@edit');
    Route::put('VehicleTypes/{vehicleType}','VehicleTypeController@update');
    Route::delete('VehicleTypes/{vehicleType}','VehicleTypeController@destroy');



});
