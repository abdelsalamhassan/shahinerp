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

Route::prefix('maintenance')->group(function() {
    Route::get('/', 'MaintenanceController@index');

    Route::get('/storages','StorageController@index');
    Route::post('/storages','StorageController@store');
   // Route::get('/storages/create','StorageController@create');
    Route::get('/storages/{storage}/edit','StorageController@edit');
    Route::put('storages/{storage}','StorageController@update');
    Route::delete('storages/{storage}','StorageController@destroy');

  //Route::resource('/storages','StorageController');


    Route::resource('units','UnitController');
});
