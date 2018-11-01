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

Route::prefix('vms')->group(function() {
    Route::get('/', 'VmsController@index')->name('vmsHome');
	Route::get('countries','CountriesController@index');
	Route::resource('cars','CarsController');
});
