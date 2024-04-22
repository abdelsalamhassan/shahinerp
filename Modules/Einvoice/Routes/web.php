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
    Route::get('/cities/{city}/edit', 'CitiesController@edit');
    Route::put('/cities/{city}', 'CitiesController@update');

    // Salesmen Route
    Route::get('/salesmen', 'SalesMenController@index');
    Route::post('/salesmen', 'SalesMenController@store');
    Route::get('/salesmen/{salesman}/edit', 'SalesMenController@edit');
    Route::put('/salesmen/{salesman}', 'SalesMenController@update');

    // Services Route
    Route::get('/services', 'ServiceController@index');
    Route::post('/services', 'ServiceController@store');
    Route::get('/services/{service}/edit', 'ServiceController@edit');
    Route::put('/services/{service}', 'ServiceController@update');

    // Customer Type Route
    Route::get('/customersType', 'CustomerTypeController@index');
    Route::post('/customersType', 'CustomerTypeController@store');
    Route::get('/customersType/{type}/edit', 'CustomerTypeController@edit');
    Route::post('/customersType/{type}', 'CustomerTypeController@update');

    // Currency Route
    Route::get('/currencies', 'CurrencyController@index');
    Route::post('/currencies', 'CurrencyController@store');
    Route::get('/currencies/{currency}/edit', 'CurrencyController@edit');
    Route::put('/currencies/{currency}', 'CurrencyController@update');

    // addresses Route
    Route::get('/addresses', 'AddressesController@index');
    Route::post('/addresses', 'AddressesController@store');
    Route::get('/addresses/{addresse}/edit', 'AddressesController@edit');
    Route::put('/addresses/{addresse}', 'AddressesController@update');

    Route::post('/addresses/type', 'AddressesController@addressType');
    Route::post('/addresses/city/by/country', 'AddressesController@cityByCountry');

    /*Companies*/
    //<editor-fold>
    Route::get('Companies', 'CompaniesController@index');
    Route::post('Companies', 'CompaniesController@store');
    Route::get('Companies/{company}/edit', 'CompaniesController@edit');
    Route::put('Companies/{company}', 'CompaniesController@update');
    Route::post('GetCompanyDetails', 'CompaniesController@getCompanyData');

    //</editor-fold>

    /*Customers*/
    //<editor-fold>
    Route::get('Customers', 'CustomersController@index');
    Route::post('Customers', 'CustomersController@store');
    Route::post('GetCustomers', 'CustomersController@getCustomersByType');
    Route::post('GetCustomerDetails', 'CustomersController@getCustomerData');
    Route::get('Customers/{customer}/edit', 'CustomersController@edit');
    Route::put('Customers/{customer}', 'CustomersController@update');
    //</editor-fold>

    /*Invoices*/
    //<editor-fold>
    Route::get('Invoices', 'InvoicesController@index');
    Route::post('Invoices', 'InvoicesController@store');
    Route::get('Invoices/{invoice}', 'InvoicesController@show');
//    Route::get('InvoicesTLV/{invoice}', 'InvoicesController@getTLV');
    Route::post('Invoices/Calculate', 'InvoicesController@calculateInvoiceItem');
    Route::post('Invoices/{invoice}/addItem', 'InvoicesController@addInvoiceItem');
    Route::post('Invoices/{invoice}/save', 'InvoicesController@saveInvoice');
    Route::post('Invoices/print', 'InvoicesController@printInvoice');
    Route::post('Invoices/send', 'InvoicesController@sendInvoice');
    Route::delete('Invoices/{item}/deleteItem', 'InvoicesController@deleteInvoiceItem');
//    Route::get('Invoices/{invoice}/mix', 'InvoicesController@inject');
    Route::get('InvoicesTLV/{invoice}', 'InvoicesController@generateTLV');

    //</editor-fold>

    // notices Route
    Route::get('notices', 'NoticesController@index');
    Route::get('notices/create/{id?}', 'NoticesController@create');
    Route::post('notices/print', 'NoticesController@printNotice');
    Route::post('notices/send', 'NoticesController@sendNotice');
    Route::post('notices/create', 'NoticesController@store');
    Route::get('notices/{notice}', 'NoticesController@show');
    Route::post('notices/{notice}/addNoticeItem', 'NoticesController@addNoticeItem');
    Route::delete('notices/{item}/deleteItem', 'NoticesController@deleteNoticeItem');
    Route::post('notices/{notice}/saveNotice', 'NoticesController@saveNotice');

    // BanckAccount Route
    Route::get('/bankAccounts', 'BankAccountController@index');
    Route::post('/bankAccounts', 'BankAccountController@store');
    Route::get('/bankAccounts/{bankAccount}/edit', 'BankAccountController@edit');
    Route::put('/bankAccounts/{bankAccount}', 'BankAccountController@update');

    // Products Route
    Route::get('/products', 'ProductController@index');
    Route::post('/products', 'ProductController@store');
    Route::get('/products/{product}/edit', 'ProductController@edit');
    Route::put('/products/{product}', 'ProductController@update');

    // IdentifierTypes Route
    Route::get('/identifierTypes', 'IdentifierTypeController@index');
    Route::post('/identifierTypes', 'IdentifierTypeController@store');
    Route::get('/identifierTypes/{type}/edit', 'IdentifierTypeController@edit');
    Route::put('/identifierTypes/{type}', 'IdentifierTypeController@update');

 // Identifier Route
    Route::get('/identifiers', 'IdentifierController@index');
    Route::post('/identifiers', 'IdentifierController@store');
    Route::get('/identifiers/{identifier}/edit', 'IdentifierController@edit');
    Route::put('/identifiers/{identifier}/', 'IdentifierController@update');
    Route::post('/identifiers/type', 'IdentifierController@identifierType');

     // Payment Type Route
     Route::get('/paymentTypes', 'PaymentTypeController@index');
     Route::post('/paymentTypes', 'PaymentTypeController@store');
     Route::get('/paymentTypes/{paymentType}/edit', 'PaymentTypeController@edit');
     Route::put('/paymentTypes/{paymentType}', 'PaymentTypeController@update');

     // Payment Terms Route
     Route::get('/paymentTerms', 'PaymentTermController@index');
     Route::post('/paymentTerms', 'PaymentTermController@store');
     Route::get('/paymentTerms/{term}/edit', 'PaymentTermController@edit');
     Route::put('/paymentTerms/{term}', 'PaymentTermController@update');


});

Route::prefix('einvoice')->middleware(['password.protect'])->group(function () {
    Route::get('/test-invoice/{id}', 'TestController@test');
    Route::get('/test-notice/{id}','TestController@signNotice');
});
