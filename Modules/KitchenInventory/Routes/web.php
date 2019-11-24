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

Route::prefix('kitcheninventory')->middleware(['auth','isActive'])->group(function() {

    Route::resource('/inventory', 'KitchenInventoriesController');
    Route::resource('/operations', 'KitchenOperationsController');

    /* Store Suppliers */
    //<editor-fold>
    Route::get('Suppliers','KitchenSupplierController@index');
    Route::post('Suppliers','KitchenSupplierController@store');
    Route::get('Suppliers/{kitchenSupplier}/edit','KitchenSupplierController@edit');
    Route::put('Suppliers/{kitchenSupplier}','KitchenSupplierController@update');
    Route::delete('Suppliers/{kitchenSupplier}','KitchenSupplierController@destroy');
    //</editor-fold>

    /* Store Items Units */
    //<editor-fold>
    Route::get('Units','KitchenItemUnitsController@index');
    Route::post('Units','KitchenItemUnitsController@store');
    Route::get('Units/{unit}/edit','KitchenItemUnitsController@edit');
    Route::put('Units/{unit}','KitchenItemUnitsController@update');
    Route::delete('Units/{unit}','KitchenItemUnitsController@destroy');
    //</editor-fold>


    /* Store Items */
    //<editor-fold>
    Route::get('Items','KitchenItemsController@index');
    Route::post('Items','KitchenItemsController@store');
    Route::get('Items/{storeItem}/edit','KitchenItemsController@edit');
    Route::put('Items/{storeItem}','KitchenItemsController@update');
    Route::delete('Items/{storeItem}','KitchenItemsController@destroy');
    //</editor-fold>


    /* Purchase Invoices */
    //<editor-fold>
    Route::get('Invoices','KitchenInvoicesController@index');
    Route::post('Invoices','KitchenInvoicesController@store');
    Route::get('Invoices/{purchaseInvoice}/edit','KitchenInvoicesController@edit');
    Route::post('Invoices/{purchaseInvoice}/addItem','KitchenInvoicesController@addPurchaseInvoiceItem');
    Route::post('Invoices/{purchaseInvoice}/save','KitchenInvoicesController@savePurchaseInvoice');
    Route::get('Invoices/{purchaseInvoice}','KitchenInvoicesController@show');
    Route::put('Invoices/{purchaseInvoice}','KitchenInvoicesController@update');
    Route::get('Invoices/{purchaseInvoice}/download','KitchenInvoicesController@downloadInvoiceAttachment');
    Route::delete('Invoices/{purchaseInvoice}','KitchenInvoicesController@destroy');
    Route::delete('Invoices/{invoiceItem}/deleteItem','KitchenInvoicesController@deletePurchaseInvoiceItem');
    Route::post('Invoices/{purchaseInvoice}/approve','KitchenInvoicesController@approveKitchenInvoice');
    //</editor-fold>


    /* Purchase Request */
    //<editor-fold>
    Route::get('kitchen_requests','KitchenRequestsController@index');
    Route::post('kitchen_requests','KitchenRequestsController@store');
    Route::post('kitchen_requests/{kitchen_request}/addItem','KitchenRequestsController@addPurchaseRequestItem');
    Route::post('kitchen_requests/{kitchen_request}/addService','KitchenRequestsController@addPurchaseRequestService');
    Route::post('kitchen_requests/{kitchen_request}/save','KitchenRequestsController@savePurchaseRequest');
    Route::post('kitchen_requests/{kitchen_request}/approve','KitchenRequestsController@approvePurchaseRequest');
    Route::post('kitchen_requests/{kitchen_request}/upload','KitchenRequestsController@uploadAttachment');
    Route::get('kitchen_requests/{kitchen_request}','KitchenRequestsController@show');
    Route::get('kitchen_requests/{kitchen_request}/print','KitchenRequestsController@printPurchaseRequest');
    Route::get('kitchen_requests/{kitchen_request}/download','KitchenRequestsController@downloadRequestAttachment');
    Route::delete('kitchen_requests/{kitchen_request}','KitchenRequestsController@destroy');
    Route::delete('PurchaseRequestItem/{kitchen_request_item}','KitchenRequestsController@deleteItem');
    Route::delete('PurchaseRequestService/{kitchen_request_service}','KitchenRequestsController@deleteService');
    //</editor-fold>


    /* Issue Orders */
    //<editor-fold>
    Route::get('IssueOrders','KitchenIssueOrdersController@index');
    Route::post('IssueOrders','KitchenIssueOrdersController@store');
    Route::get('IssueOrders/{kitchenIssueOrder}','KitchenIssueOrdersController@show');
    Route::delete('IssueOrders/{kitchenIssueOrder}','KitchenIssueOrdersController@destroy');
    Route::get('IssueOrders/{kitchenIssueOrder}/download','KitchenIssueOrdersController@downloadOrderAttachment');
    //</editor-fold>


    /* Store Items Quantities */
    //<editor-fold>
    Route::get('StoreItemQuantities','KitchenIssuesController@index');
    //    Route::post('StoreItemEntries','StoreItemEntryController@store');
        Route::get('StoreItemQuantities/{storeItem}/newEntry','KitchenIssuesController@addNewQuantity');
        Route::get('StoreItemQuantities/{storeItem}/newIssue','KitchenIssuesController@issueFreeQuantity');
        Route::get('StoreItemQuantities/{storeItemQuantity}/newReservedIssue','KitchenIssuesController@issueReservedQuantity');
        //    Route::post('StoreItemEntries/{storeItemEntry}/upload','StoreItemEntryController@uploadEntryAttachment');
        //    Route::get('StoreItemEntries/{storeItemEntry}/edit','StoreItemEntryController@edit');
        //    Route::put('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@update');
        //    Route::delete('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@destroy');
        //</editor-fold>

        /* Store Items Issues */
        //<editor-fold>
        Route::post('StoreItemIssues/IssueFreeMaterial','KitchenIssuesController@issueFreeQuantity');
        Route::post('StoreItemIssues/IssueReservedMaterial','KitchenIssuesController@issueReservedQuantity');
        Route::post('StoreItemIssues/{storeItemIssue}/upload','KitchenIssuesController@uploadIssueAttachment');
        Route::get('StoreItemIssues/{storeItemIssue}/download','KitchenIssuesController@downloadIssueAttachment');
        //    Route::post('StoreItemIssues/return','KitchenIssuesController@returnIssueQuantity');
        //    Route::post('StoreItemEntries','StoreItemEntryController@store');
        //    Route::get('StoreItemEntries/{storeItemEntry}/edit','StoreItemEntryController@edit');
        //    Route::put('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@update');
         Route::delete('StoreItemIssues/{storeItemIssue}','KitchenIssuesController@destroy');
    //</editor-fold>

    /* AJAX RequestS */
    //<editor-fold>

    Route::post('item_details','KitchenRequestsController@getItemDetails');

    //</editor-fold>

});
