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

Route::prefix('finance')->group(function() {

    Route::get('/', 'FinanceController@index');

    Route::get('/custodies' , 'CustodyController@index')->name('custodies.index');
    Route::post('/custodies' , 'CustodyController@store')->name('custodies.store');
    Route::get('/custodies/{custody}' , 'CustodyController@show')->name('custodies.show');
    Route::get('/custodies/{custody}/edit' , 'CustodyController@edit')->name('custodies.edit');
    Route::put('/custodies/{custody}' , 'CustodyController@update')->name('custodies.update');
    Route::delete('/custodies/{custody}' , 'CustodyController@destroy')->name('custodies.destroy');

    Route::post('/custodies/{custody}/addInvoices' , 'CustodyController@addCustodyInvoice')->name('custodies.addInvoices');
    Route::post('/custodies/{custody}/saveCustody' , 'CustodyController@saveCustody')->name('custodies.saveCustody');
    Route::delete('/custodies/{invoice}/deleteInvoices' , 'CustodyController@deleteInvoice')->name('custodies.deleteInvoice');

    Route::get('custodies/{custody}/download', 'CustodyController@downloadCustodyAttachment')->name('custodies.download');
    Route::get('custodies/{custody}/print', 'CustodyController@printCustody')->name('custodies.print');


});
