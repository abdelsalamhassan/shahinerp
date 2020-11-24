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

Route::prefix('industrySales')->middleware(['auth', 'isActive'])->group(function() {
    
    Route::get('/', 'StrumisController@index');
    Route::get('/wizard', 'StrumisController@wizard');
    Route::get('/testdata', 'StrumisController@testData');
    Route::get('/download/{attachment}', 'StrumisController@create');
    Route::get('/transfer/{attachment}', 'StrumisController@store');

    Route::get('/customers','CustomerController@index');
    Route::post('/customer','CustomerController@store');
    Route::get('/customer/{id}','CustomerController@show');
    Route::put('/customer/{customer}/edit','CustomerController@edit');
    Route::get('/customer/{customer}','CustomerController@update');
    Route::delete('/customer/{customer}','CustomerController@destory');

    Route::get('/addresses ','AddressController@index');
    Route::post('/address ','AddressController@store');
    Route::put('/address /{customer_address}/edit','AddressController@edit');
    Route::get('/address /{customer_address} ','AddressController@update');
    Route::delete('/address /{customer_address}  ','AddressController@destory');

    Route::get('/enquiries','EnquiryController@index');
    Route::post('/enquiries','EnquiryController@store');
    Route::get('/enquiries/{enquiry}/edit','EnquiryController@edit');
    Route::put('/enquiries/{enquiry}','EnquiryController@update');
    Route::delete('/enquiries/{enquiry}','EnquiryController@destory');

    Route::get('/contracts','ContractController@index');
    Route::get('/contracts/create','ContractController@create');
    Route::post('/contracts','ContractController@store');
    Route::get('/contracts/{contract}/edit','ContractController@edit');
    Route::put('/contracts/{contract}','ContractController@update');
    Route::delete('/contracts/{contract}','ContractController@destory');

    Route::get('/attachments','AttachmentsController@index');
    Route::post('/attachment','AttachmentsController@store');
    Route::delete('/attachment/{attachment}','AttachmentsController@destory');

});
