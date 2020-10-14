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
    Route::get('/', 'StrumisController@index');
    Route::get('/download/{attachment}', 'StrumisController@create');
    Route::get('/transfer/{attachment}', 'StrumisController@store');


//    Route::get('/customers','CustomerController@index');
    Route::resource('/customers','CustomerController');


    Route::resource('/customer_address','CustomerController');

    Route::get('/enquiry','EnquiryController@index');
//    Route::get('/enquiry','CustomerController@edit');
});
