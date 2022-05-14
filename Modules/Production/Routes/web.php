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

    /* Jobs */
    //<editor-fold>
    Route::get('jobs','JobsController@index')->name('jobs.index');
    Route::post('jobs','JobsController@store')->name('jobs.store');
    Route::get('jobs/{job}/edit','JobsController@edit')->name('jobs.edit');
    Route::put('jobs/{job}','JobsController@update')->name('jobs.update');
    Route::delete('jobs/{id}','JobsController@delete')->name('jobs.delete');
    //</editor-fold>

    /* Zones */
    //<editor-fold>
    Route::get('zones','ZonesController@index')->name('zones.index');
    Route::get('zones/create','ZonesController@create')->name('zones.create');
    Route::post('zones','ZonesController@store')->name('zones.store');
    Route::get('zones/{id}','ZonesController@show')->name('Zones.show');
    Route::get('zones/{zone}/edit','ZonesController@edit')->name('zones.edit');
    Route::put('zones/{zone}','ZonesController@update')->name('zones.update');
    Route::delete('zones/{id}','ZonesController@delete')->name('zones.delete');
    //</editor-fold>


    /*Tekla Files*/
    //<editor-fold>
    Route::get('/teklaFiles', 'TeklaFilesController@index');
    Route::post('/teklaFiles', 'TeklaFilesController@store');
    Route::get('/teklaFiles/{file}', 'TeklaFilesController@show')->name('teklaFile.show');
    Route::post('/teklaFiles/{file}', 'TeklaFilesController@process')->name('teklaFile.process');
    Route::post('/teklaFiles/{file}/import', 'TeklaFilesController@import')->name('teklaFile.import');
    Route::delete('teklaFiles/{file}','TeklaFilesController@destroy')->name('teklaFile.delete');
    //</editor-fold>

    /*Tekla Files*/
    //<editor-fold>
    Route::post('/zones/getByJobId/', 'ZonesController@getZonesByJob')->name('zones.byJob');
    //</editor-fold>

    /*Tekla Files*/
    //<editor-fold>
    Route::post('/buildings/getByZoneId/', 'BuildingsController@getBuildingsByZone')->name('buildings.byZone');
    //</editor-fold>


    /*Tekla Files*/
    //<editor-fold>
    Route::get('/teklaRecord/{record}/edit', 'TeklaRecordsController@edit')->name('teklaRecord.edit');
    Route::put('/teklaRecord/{record}', 'TeklaRecordsController@update')->name('teklaRecord.update');
    //</editor-fold>

    /*Tekla Files*/
    //<editor-fold>
    Route::get('/pieces', 'PiecesController@index');
    Route::post('/pieces', 'PiecesController@getPieces')->name('pieces.get');
    //</editor-fold>
});
