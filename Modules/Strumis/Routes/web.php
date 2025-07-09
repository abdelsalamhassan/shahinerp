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

Route::prefix('strumis')->middleware(['auth', 'isActive'])->group(function() {

    Route::get('/', 'StrumisController@index');
   /* Route::get('/wizard', 'StrumisController@wizard');
    Route::get('/testdata', 'StrumisController@testData');
    Route::get('/download/{attachment}', 'StrumisController@create');
    Route::get('/transfer/{attachment}', 'StrumisController@store');*/

    Route::get('/customers','CustomerController@index');
    Route::get('/customer_addresses/{customer}','CustomerController@customerAddresses');
    Route::post('/customer','CustomerController@store');
    Route::get('/customer/{customer}','CustomerController@show');
//    Route::get('/customer/{customer}/edit','CustomerController@edit');
    Route::put('/customer/{customer}','CustomerController@update');
    Route::delete('/customer/{customer}','CustomerController@destroy');

//    Route::get('/addresses','AddressController@index');
    Route::get('/find_address/{address}','AddressController@findAddress');
    Route::post('/address','AddressController@store');
//    Route::put('/address/{customer_address}/edit','AddressController@edit');
//    Route::get('/address/{customer_address}','AddressController@update');
    Route::delete('/address/{address}','AddressController@destroy');

    Route::get('/enquiries','EnquiryController@index');
    Route::post('/enquiry','EnquiryController@store');
    Route::put('/enquiry/details/{enquiry}','EnquiryController@enquiryDetails');
    Route::put('/enquiry/final_details/{enquiry}','EnquiryController@finalDetails');
    Route::get('/enquiry/{enquiry}/edit','EnquiryController@edit');
    Route::get('/enquiry/{enquiry}','EnquiryController@show');
    Route::put('/enquiry/{enquiry}','EnquiryController@update');
    Route::delete('/enquiry/{enquiry}','EnquiryController@destroy');
    Route::get('/enquiry_info/{enquiry}','EnquiryController@enquiryInfo');

    Route::get('/contracts','ContractController@index');
    Route::get('/contract/{contract}','ContractController@show');
    Route::post('/contract','ContractController@store');
    Route::put('/contract/details/{contract}','ContractController@contractDetails');
    Route::delete('/contract/{contract}','ContractController@destroy');
    Route::post('/contractSiteDetails/{contract}','ContractController@siteDetails');


    Route::get('/projects','ProjectController@index');
    Route::post('/project','ProjectController@store');
    Route::delete('/project/{project}','ProjectController@destroy');

//    Route::get('/attachments','AttachmentsController@index');
    Route::get('/attachment/{attachment}/download','AttachmentsController@download');
    Route::post('/attachment','AttachmentsController@store');
    Route::delete('/attachment/{attachment}','AttachmentsController@destroy');

    Route::post('{contract}/invoice','InvoicingContractController@addInvoicing');
    Route::put('invoice/{invoiceDetail}','InvoicingContractController@editInvoicing');
    Route::delete('/invoice/{invoiceDetail}','InvoicingContractController@destroy');


    Route::get('/sales-quotation-reports', 'SalesQuotationReportController@index')->name('sales-quotation-reports.index');
    Route::get('/sales-quotation-report/create', 'SalesQuotationReportController@create');
    Route::post('/sales-quotation-report', 'SalesQuotationReportController@store');
    Route::get('/sales-quotation-report/{salesQuotationReport}', 'SalesQuotationReportController@show');
    Route::get('/sales-quotation-report/{salesQuotationReport}/edit', 'SalesQuotationReportController@edit');
    Route::put('/sales-quotation-report/{salesQuotationReport}', 'SalesQuotationReportController@update');
    Route::delete('/sales-quotation-report/{salesQuotationReport}', 'SalesQuotationReportController@destroy');
    Route::get('/sales-quotation-reports/pdf/{id}', 'SalesQuotationReportController@generatePdf');

});
