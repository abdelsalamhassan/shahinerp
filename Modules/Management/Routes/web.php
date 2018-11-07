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

Route::prefix('management')->middleware('auth')->group(function() {
    Route::get('/', 'ManagementController@index')->name('management.home');

    /* Groups Routes*/
    Route::get('groups','GroupController@index');
    Route::post('groups','GroupController@store');
    Route::get('groups/{group}/edit','GroupController@edit');
    Route::put('groups/{group}','GroupController@update');
    Route::delete('groups/{group}','GroupController@destroy');

//    Route::resource('groups','GroupController');

    /* Module Routes*/
    Route::get('modules','ModuleController@index');
    Route::get('modules/{module}/edit','ModuleController@edit');

    /* Users Routes*/
    Route::get('users','UserController@index');
//    Route::post('groups','GroupController@store');
//    Route::get('groups/{group}/edit','GroupController@edit');
//    Route::put('groups/{group}','GroupController@update');
//    Route::delete('groups/{group}','GroupController@destroy');
});
