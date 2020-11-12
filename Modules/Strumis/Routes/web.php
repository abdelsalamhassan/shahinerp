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

Route::prefix('strumis')->group(function() {
//    Route::get('/', 'StrumisController@index');
    Route::get('/download/{attachment}', 'StrumisController@create');
    Route::get('/transfer/{attachment}', 'StrumisController@store');

//    Route::resource('/customers','CustomerController');
    Route::get('/customers','CustomerController@index');
    Route::post('/customers','CustomerController@store');
    Route::put('/customers/{customer}/edit','CustomerController@edit');
    Route::get('/customers/{customer}','CustomerController@update');
    Route::delete('/customers/{customer}','CustomerController@destory');

//    Route::resource('/customer_address','CustomerAddressController');
    Route::get('/customer_address ','CustomerAddressController@index');
    Route::post('/customer_address ','CustomerAddressController@store');
    Route::put('/customer_address /{customer_address}/edit','CustomerAddressController@edit');
    Route::get('/customer_address /{customer_address} ','CustomerAddressController@update');
    Route::delete('/customer_address /{customer_address}  ','CustomerAddressController@destory');

//    Route::resource('/enquiry','EnquiryController');
    Route::get('/enquiries','EnquiryController@index');
    Route::post('/enquiries','EnquiryController@store');
    Route::get('/enquiries/{enquiry}/edit','EnquiryController@edit');
    Route::put('/enquiries/{enquiry}','EnquiryController@update');
    Route::delete('/enquiries/{enquiry}','EnquiryController@destory');



    //    Route::resource('/contracts','ContractController');
    Route::get('/contracts','ContractController@index');
    Route::get('/contracts/create','ContractController@create');
    Route::post('/contracts','ContractController@store');
    Route::get('/contracts/{contract}/edit','ContractController@edit');
    Route::put('/contracts/{contract}','ContractController@update');
    Route::delete('/contracts/{contract}','ContractController@destory');


});
