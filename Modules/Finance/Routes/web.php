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

Route::prefix('finance')->middleware(['auth', 'isActive'])->group(function() {

    Route::get('/', 'FinanceController@index');

    Route::get('/custodians' , 'CustodianController@index')->name('custodians.index');
    Route::post('/custodians' , 'CustodianController@store')->name('custodians.store');
    Route::get('/custodians/{custodian}/edit' , 'CustodianController@edit')->name('custodians.edit');
    Route::put('/custodians/{custodian}' , 'CustodianController@update')->name('custodians.update');
    Route::delete('/custodians/{custodian}/' , 'CustodianController@edit')->name('custodians.delete');

    Route::get('/custodyTypes' , 'CustodyTypeController@index')->name('custodyTypes.index');
    Route::post('/custodyTypes' , 'CustodyTypeController@store')->name('custodyTypes.store');
    Route::get('/custodyTypes/{custodyType}/edit' , 'CustodyTypeController@edit')->name('custodyTypes.edit');
    Route::put('/custodyTypes/{custodyType}' , 'CustodyTypeController@update')->name('custodyTypes.update');
    Route::delete('/custodyTypes/{custodyType}/' , 'CustodyTypeController@edit')->name('custodyTypes.delete');



    Route::get('/custodies' , 'CustodyController@index')->name('custodies.index');
    Route::post('/custodies' , 'CustodyController@store')->name('custodies.store');
    Route::get('/custodies/{custody}' , 'CustodyController@show')->name('custodies.show');
    Route::get('/custodies/{custody}/edit' , 'CustodyController@edit')->name('custodies.edit');
    Route::put('/custodies/{custody}' , 'CustodyController@update')->name('custodies.update');
    Route::delete('/custodies/{custody}' , 'CustodyController@destroy')->name('custodies.destroy');

    Route::post('/custodies/{custody}/addInvoices' , 'CustodyController@addCustodyInvoice')->name('custodies.addInvoices');
    Route::post('/custodies/{custody}/saveCustody' , 'CustodyController@saveCustody')->name('custodies.saveCustody');
    Route::post('/custodies/{custody}/accountApproval' , 'CustodyController@accountApproval')->name('custodies.accountApproval');
    Route::delete('/custodies/{invoice}/deleteInvoices' , 'CustodyController@deleteInvoice')->name('custodies.deleteInvoice');

    Route::get('custodies/{custody}/download', 'CustodyController@downloadCustodyAttachment')->name('custodies.download');
    Route::get('custodies/{custody}/downloadPR', 'CustodyController@downloadPRAttachment')->name('custodies.downloadPR');
    Route::get('custodies/{custody}/print', 'CustodyController@printCustody')->name('custodies.print');


});
