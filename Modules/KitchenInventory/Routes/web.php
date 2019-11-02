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

Route::prefix('kitcheninventory')->middleware(['auth','isActive'])->group(function() {


    Route::resource('/inventory', 'KitchenInventoryController');
    Route::resource('/units', 'itemUnitsController');
    Route::resource('/items', 'KitchenItemsController');
    Route::resource('/operations', 'KitchenOperationsController');



    /* Store Suppliers */
    //<editor-fold>
    Route::get('Suppliers','KitchenSupplierController@index');
    Route::post('Suppliers','KitchenSupplierController@store');
    Route::get('Suppliers/{kitchenSupplier}/edit','KitchenSupplierController@edit');
    Route::put('Suppliers/{kitchenSupplier}','KitchenSupplierController@update');
    Route::delete('Suppliers/{kitchenSupplier}','KitchenSupplierController@destroy');
    //</editor-fold>


    /* Store Items Units */
    //<editor-fold>
    Route::get('Units','KitchenItemUnitsController@index');
    Route::post('Units','KitchenItemUnitsController@store');
    Route::get('Units/{unit}/edit','KitchenItemUnitsController@edit');
    Route::put('Units/{unit}','KitchenItemUnitsController@update');
    Route::delete('Units/{unit}','KitchenItemUnitsController@destroy');
    //</editor-fold>


    /* Store Items */
    //<editor-fold>
    Route::get('Items','KitchenItemsController@index');
    Route::post('Items','KitchenItemsController@store');
    Route::get('Items/{storeItem}/edit','KitchenItemsController@edit');
    Route::put('Items/{storeItem}','KitchenItemsController@update');
    Route::delete('Items/{storeItem}','KitchenItemsController@destroy');
    //</editor-fold>

});
