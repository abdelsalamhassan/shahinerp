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

Route::prefix('einvoice')->middleware(['auth', 'isActive'])->group(function () {
    Route::get('/', 'EinvoiceController@index');
    // Cities Route
    Route::get('/cities', 'CitiesController@index');
    Route::post('/cities', 'CitiesController@store');

    // Salesmen Route
    Route::get('/sales-men', 'SalesMenController@index');
    Route::post('/sales-men', 'SalesMenController@store');

    // Services Route
    Route::get('/services', 'ServiceController@index');
    Route::post('/services', 'ServiceController@store');

    // Customer Type Route
    Route::get('/customersType', 'CustomerTypeController@index');
    Route::post('/customersType', 'CustomerTypeController@store');

    // Currency Route
    Route::get('/currencies', 'CurrencyController@index');
    Route::post('/currencies', 'CurrencyController@store');

    // addresses Route
    Route::get('/addresses', 'AddressesController@index');
    Route::post('/addresses', 'AddressesController@store');

    Route::post('/addresses/type', 'AddressesController@addressType');
    Route::post('/addresses/city/by/country', 'AddressesController@cityByCountry');

    /*Companies*/
    //<editor-fold>
    Route::get('Companies', 'CompaniesController@index');
    Route::post('Companies', 'CompaniesController@store');
    Route::post('GetCompanyUserTypes', 'CompaniesController@getCompanyUserTypes');
    //</editor-fold>

    /*Customers*/
    //<editor-fold>
    Route::get('Customers', 'CustomersController@index');
    Route::post('Customers', 'CustomersController@store');
    Route::post('GetCustomers', 'CustomersController@getCustomersByType');
    //</editor-fold>

    /*Invoices*/
    //<editor-fold>
    Route::get('Invoices', 'InvoicesController@index');
    Route::post('Invoices', 'InvoicesController@store');
    Route::get('Invoices/{invoice}', 'InvoicesController@show');
    Route::post('Invoices/{invoice}/addItem', 'InvoicesController@addInvoiceItem');
    Route::post('Invoices/{invoice}/save', 'InvoicesController@saveInvoice');
    Route::post('Invoices/print', 'InvoicesController@printInvoice');

    Route::get('Invoices/{invoice}/createNotice', 'InvoicesController@createNotice');
    Route::get('Invoices/allNotices', 'InvoicesController@allNotices');
    Route::post('Invoices/{invoice}/storeNewNotice', 'InvoicesController@storeNewNotice');

    Route::get('Invoices/{invoice}/notice/{notice}', 'InvoicesController@notice');
    Route::post('Invoices/{notice}/addNotice/', 'InvoicesController@addInvoiceNotice');
    Route::post('Invoices/{notice}/saveNotice', 'InvoicesController@saveNotice');

    //</editor-fold>

    // notices Route
    Route::get('/notices', 'NoticesController@index');
    Route::post('/notices', 'NoticesController@store');
    Route::post('/notices/getInvoice', 'NoticesController@getInvoice');
    // Route::post('/notices/{id}', 'NoticesController@show');

});
