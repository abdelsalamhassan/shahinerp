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

Route::prefix('management')->middleware(['auth','isActive'])->group(function() {
    Route::get('/', 'ManagementController@index')->name('management.home');

    /* Groups Routes*/
    Route::get('groups','GroupController@index');
    Route::post('groups','GroupController@store');
    Route::get('groups/{group}/edit','GroupController@edit');
    Route::put('groups/{group}','GroupController@update');
    Route::delete('groups/{group}','GroupController@destroy');

//    Route::resource('groups','GroupController');

    /* Module Routes*/
    Route::get('modules','ModuleController@index');
    Route::get('modules/{module}/edit','ModuleController@edit');
    Route::put('modules/{module}','ModuleController@update');
    Route::get('modules/{module}/enable','ModuleController@enable');
    Route::get('modules/{module}/disable','ModuleController@disable');

    /* Units Routes*/
    Route::get('units','UnitController@index');
    Route::post('units','UnitController@store');
    Route::post('units/moduleUnits','UnitController@getModuleUnits');
    Route::get('units/{unit}/edit','UnitController@edit');
    Route::put('units/{unit}','UnitController@update');
    Route::delete('units/{unit}','UnitController@destroy');

    /* Pages Routes*/
    Route::get('pages','PageController@index');
    Route::post('pages','PageController@store');
    Route::post('pages/unitPages','PageController@getUnitPages');
    Route::get('pages/{page}/edit','PageController@edit');
    Route::put('pages/{page}','PageController@update');
    Route::delete('pages/{page}','PageController@destroy');

    /* Users Routes*/
    Route::get('users','UserController@index');
    Route::post('users','UserController@store');
    Route::get('users/{user}/edit','UserController@edit');
    Route::put('users/{user}','UserController@update');
    Route::post('users/{user}/activate','UserController@activate');
    Route::post('users/{user}/deactivate','UserController@deactivate');
    Route::post('users/{user}/resetPassword','UserController@resetUserPassword');
//    Route::delete('groups/{group}','GroupController@destroy');

    /* Sections Routes*/
    Route::get('sections','SectionController@index');
    Route::post('sections','SectionController@store');
    Route::get('sections/{section}/edit','SectionController@edit');
    Route::put('sections/{section}','SectionController@update');
    Route::delete('sections/{section}','SectionController@destroy');

    /* Permissions Routes*/
    Route::get('permissions','PermissionsController@index');
    Route::post('permissions/groupPermissions','PermissionsController@getGroupPermissions');
    Route::post('permissions','PermissionsController@store');

    /* Profile Routes*/
    Route::get('profile','ProfileController@index');
    Route::post('changePassword','ProfileController@changePassword');
    Route::post('changePicture','ProfileController@changePicture');


    /* Begin Notifications Routes*/
    Route::get('notifications','NotificationsController@index');
    Route::post('notifications','NotificationsController@readAllNotifications');
    Route::post('notifications/{notification}/read','NotificationsController@readNotification');
    Route::post('notifications/read','NotificationsController@readAllNotifications');
    /*        End Notifications Routes                 */

    /*        Begin Taxes Routes               */
    Route::get('/taxes' , 'TaxController@index');
    Route::post('/taxes' , 'TaxController@store');
    Route::get('/taxes/{tax}/edit', 'TaxController@edit');
    Route::put('/taxes/{tax}', 'TaxController@update');
    Route::delete('/taxes/{tax}','TaxController@destroy');
    /*        End Taxes Routes                 */

    /*        Begin Factories Routes               */
    Route::get('/factories' , 'FactoriesController@index');
    Route::post('/factories' , 'FactoriesController@store');
    Route::get('/factories/create' , 'FactoriesController@create');
    Route::get('/factories/{factory}/edit' , 'FactoriesController@edit');
    Route::put('/factories/{factory}' , 'FactoriesController@update');
    Route::delete('/factories/{factory}' , 'FactoriesController@destroy');
    /*        End Factories Routes                 */

    /*        Begin Areas Routes                   */
    Route::get('/areas' , 'AreasController@index');
    Route::post('/areas' , 'AreasController@store');
    Route::get('/areas/create' , 'AreasController@create');
    Route::get('/areas/{area}/edit' , 'AreasController@edit');
    Route::put('/areas/{area}' , 'AreasController@update');
    Route::delete('/areas/{area}' , 'AreasController@destroy');
    /*        End Areas Routes                     */
});
