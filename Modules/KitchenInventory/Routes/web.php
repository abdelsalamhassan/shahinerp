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

Route::prefix('kitcheninventory')->group(function() {


    Route::resource('/inventory', 'KitchenInventoryController');
    Route::resource('/units', 'itemUnitsController');
    Route::resource('/items', 'KitchenItemsController');
    Route::resource('/operations', 'KitchenOperationsController');







});
