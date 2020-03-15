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

Route::prefix('maintenance')->middleware(['auth','isActive'])->group(function() {
    Route::get('/', 'MaintenanceController@index');

    //Storage Route
    Route::get('/storages','StorageController@index');
    Route::post('/storages','StorageController@store');
    Route::get('/storages/{storage}/edit','StorageController@edit');
    Route::put('storages/{storage}','StorageController@update');
    Route::delete('storages/{storage}','StorageController@destroy');


    //Unit Route
    Route::get('/units','UnitController@index');
    Route::post('/units','UnitController@store');
   Route::get('/units/{unit}/edit','UnitController@edit');
   Route::put('/units/{unit}','UnitController@update');
   Route::delete('/units/{unit}','UnitController@destroy');

    //Type Route
    Route::get('/types','TypeController@index');
    Route::post('/types','TypeController@store');
    Route::get('/types/{type}/edit','TypeController@edit');
    Route::put('/types/{type}','TypeController@update');
    Route::delete('/types/{type}','TypeController@destroy');

//Shelve Route
    Route::get('/shelves','ShelveController@index');
    Route::post('/shelves','ShelveController@store');
    Route::get('/shelves/{shelve}/edit','ShelveController@edit');
    Route::put('/shelves/{shelve}','ShelveController@update');
    Route::delete('/shelves/{shelve}','ShelveController@destroy');

    //Machine Controller
    Route::get('/machines','MachineController@index');
    Route::post('/machines','MachineController@store');
    Route::get('/machines/{machine}/{edit}','MachineController@edit');
    Route::put('/machines/{machine}','MachineController@update');
    Route::delete('/machines/{machine}','MachineController@destroy');

    //Item Route
    Route::get('/items','ItemController@index');
    Route::post('/items','ItemController@store');
    Route::get('/items/{item}/edit','ItemController@edit');
    Route::put('/items/{item}','ItemController@update');
    Route::delete('/items/{item}','ItemController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');


    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Supplier Controller
    Route::get('/suppliers','SupplierController@index');
    Route::post('/suppliers','SupplierController@store');
    Route::get('/suppliers/{supplier}/edit','SupplierController@edit');
    Route::put('/suppliers/{supplier}','SupplierController@update');
    Route::delete('/suppliers/{supplier}','SupplierController@destroy');

    //Maintenance request
    Route::get('/requests','MaintenanceRequestController@index');
    Route::post('/requests','MaintenanceRequestController@store');

});
