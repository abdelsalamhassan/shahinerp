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

Route::prefix('einvoice')->middleware(['auth','isActive'])->group(function() {
    Route::get('/', 'EinvoiceController@index');
    // Salesmen Route
    Route::get('/sales-men', 'SalesMenController@index');
    Route::post('/sales-men', 'SalesMenController@store');
    Route::get('/sales-men/{salesMen}/edit', 'SalesMenController@edit');
    Route::put('/sales-men/{salesMen}', 'SalesMenController@update');
    Route::delete('/sales-men/{salesMen}', 'SalesMenController@destroy');

    // Services Route
    Route::get('/services', 'ServiceController@index');
    Route::post('/services', 'ServiceController@store');
    Route::get('/services/{service}/edit', 'ServiceController@edit');
    Route::put('/services/{service}', 'ServiceController@update');
    Route::delete('/services/{service}', 'ServiceController@destroy');

    // Customer Type Route
    Route::get('/customersType', 'CustomerTypeController@index');
    Route::post('/customersType', 'CustomerTypeController@store');
    Route::get('/customersType/{customer}/edit', 'CustomerTypeController@edit');
    Route::put('/customersType/{customer}', 'CustomerTypeController@update');
    Route::delete('/customersType/{customer}', 'CustomerTypeController@destroy');

    // Currency Route
    Route::get('/currencies', 'CurrencyController@index');
    Route::post('/currencies', 'CurrencyController@store');
    Route::get('/currencies/{currency}/edit', 'CurrencyController@edit');
    Route::put('/currencies/{currency}', 'CurrencyController@update');
    Route::delete('/currencies/{currency}', 'CurrencyController@destroy');

    // addresses Route
    Route::get('/addresses', 'AddresssesController@index');
    Route::post('/addresses', 'AddresssesController@store');
    Route::get('/addresses/{addresse}/edit', 'AddresssesController@edit');
    Route::put('/addresses/{addresse}', 'AddresssesController@update');
    Route::delete('/addresses/{addresse}', 'AddresssesController@destroy');

    Route::post('/addresses/type', 'AddresssesController@addressType');
    Route::post('/addresses//city/by/country', 'AddresssesController@cityByCountry');




    /*Companies*/
    //<editor-fold>
    Route::get('Companies','CompaniesController@index');
    Route::post('Companies','CompaniesController@store');
    Route::post('GetCompanyUserTypes','CompaniesController@getCompanyUserTypes');
//    Route::get('VehicleTypes/{vehicleType}/edit','VehicleTypeController@edit');
//    Route::put('VehicleTypes/{vehicleType}','VehicleTypeController@update');
    //Route::delete('VehicleTypes/{vehicleType}','VehicleTypeController@destroy');
    //</editor-fold>


    /*Customers*/
    //<editor-fold>
    Route::get('Customers','CustomersController@index');
    Route::post('Customers','CustomersController@store');
//    Route::get('VehicleTypes/{vehicleType}/edit','VehicleTypeController@edit');
//    Route::put('VehicleTypes/{vehicleType}','VehicleTypeController@update');
    //Route::delete('VehicleTypes/{vehicleType}','VehicleTypeController@destroy');
    //</editor-fold>


    /*Invoices*/
    //<editor-fold>
    Route::get('/Invoices', 'InvoicesController@index');
    Route::post('/Invoices', 'InvoicesController@store');
//    Route::get('/invoices/{invoice}/edit', 'InvoiceController@edit');
//    Route::put('/invoices/{invoice}', 'InvoiceController@update');
//    Route::delete('/invoices/{invoice}', 'InvoiceController@destroy');
    //</editor-fold>

});
