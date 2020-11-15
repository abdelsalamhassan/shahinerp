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

//Route::get('/', function () {
//    return redirect(route('login'));
//});

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Modules\Vms\Entities\Authorization;
use Modules\Vms\Notifications\AuthorizationExpiration;

Auth::routes(['register' => false]);

Route::redirect('/', url('/login'));

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/changeLang', 'HomeController@setLocale')->name('chgLang');

Route::get('/getStyle', 'HomeController@getStyle');
//Route::get('/getStyle0', 'HomeController@getStyle0');
Route::get('/getStyle2', 'HomeController@getStyle2');

Route::get('/changeStyle', 'HomeController@setStyle');


Route::get('/taxes' , 'TaxController@index');
Route::post('/taxes' , 'TaxController@store');
Route::get('/taxes/{tax}/edit', 'TaxController@edit');
Route::put('/taxes/{tax}', 'TaxController@update');
Route::delete('/taxes/{tax}','TaxController@destroy');



Route::get('/strumis',function (){
    return view('strumis.customerAddress')->with(['pageTitle' => 'Strumis']);
});
Route::get('/email',function (){
//    $unreadNotifications        = auth()->user()->unreadNotifications;
//    dd($unreadNotifications);
    /*dispatch(function () {
        Mail::raw('Test Mail',function($message){
            $message->subject('Shahin ERP');
            $message->to('alamir.mahmoud64@gmail.com');
        });
    });*/
//   Mail::raw('Test Mail',function($message){
//      $message->subject('Test');
//      $message->to('alamir@alshahinmail.com');
//   });
   $user=Auth::user();
//   dd($user);
   $auth = Authorization::find(3);
//    Notification::route('mail', 'alamir@alshahinmail.com')
//        ->route('database', $user)
    $user->notify(new AuthorizationExpiration($auth));
});

