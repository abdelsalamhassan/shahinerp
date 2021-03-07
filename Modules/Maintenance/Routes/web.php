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

Route::prefix('maintenance')->middleware(['auth', 'isActive'])->group(function () {
    Route::get('/', 'MaintenanceController@index');

    //Storage Route
    Route::get('/storages', 'StorageController@index');
    Route::post('/storages', 'StorageController@store');
    Route::get('/storages/{storage}/edit', 'StorageController@edit');
    Route::put('storages/{storage}', 'StorageController@update');
    Route::delete('storages/{storage}', 'StorageController@destroy');

    //Unit Route
    Route::get('/units', 'UnitController@index');
    Route::post('/units', 'UnitController@store');
    Route::get('/units/{unit}/edit', 'UnitController@edit');
    Route::put('/units/{unit}', 'UnitController@update');
    Route::delete('/units/{unit}', 'UnitController@destroy');

    //Type Route
    Route::get('/types', 'TypeController@index');
    Route::post('/types', 'TypeController@store');
    Route::get('/types/{type}/edit', 'TypeController@edit');
    Route::put('/types/{type}', 'TypeController@update');
    Route::delete('/types/{type}', 'TypeController@destroy');

    //Shelve Route
    Route::get('/shelves', 'ShelveController@index');
    Route::post('/shelves', 'ShelveController@store');
    Route::get('/shelves/{shelve}/edit', 'ShelveController@edit');
    Route::put('/shelves/{shelve}', 'ShelveController@update');
    Route::delete('/shelves/{shelve}', 'ShelveController@destroy');

    //Machine Controller
    Route::get('/machines', 'MachineController@index');
    Route::post('/machines', 'MachineController@store');
    Route::get('/machines/{machine}/{edit}', 'MachineController@edit');
    Route::put('/machines/{machine}', 'MachineController@update');
    Route::delete('/machines/{machine}', 'MachineController@destroy');

    //Item Route
    Route::get('/items', 'ItemController@index');
    Route::get('/inventory', 'ItemController@inventory');
    // Route::get('/item/{machine}', 'ItemController@show');
    Route::post('/items', 'ItemController@store');
    Route::get('/items/{item}/edit', 'ItemController@edit');
    Route::put('/items/{item}', 'ItemController@update');
    Route::delete('/items/{item}', 'ItemController@destroy');
    Route::get('/items/{item}', 'ItemController@show');

    //Supplier Controller
    Route::get('/suppliers', 'SupplierController@index');
    Route::post('/suppliers', 'SupplierController@store');
    Route::get('/suppliers/{supplier}/edit', 'SupplierController@edit');
    Route::put('/suppliers/{supplier}', 'SupplierController@update');
    Route::delete('/suppliers/{supplier}', 'SupplierController@destroy');

    //Manufacturer Route
    Route::get('/manufacturers', 'MachineManufacturersController@index');
    Route::post('/manufacturer', 'MachineManufacturersController@store');
    Route::get('/manufacturer/{manufacturer}/edit', 'MachineManufacturersController@edit');
    Route::put('/manufacturer/{manufacturer}', 'MachineManufacturersController@update');
    Route::delete('/manufacturer/{manufacturer}', 'MachineManufacturersController@destroy');

    // user machines route

    //  Route::resource('/user_machines' , 'UserMachineController');
    Route::get('/user_machines', 'UserMachineController@index');
    Route::post('/user_machines', 'UserMachineController@store');
    Route::get('/user_machines/{user_machine}/edit', 'UserMachineController@edit');
    Route::put('/user_machines/{user_machine}', 'UserMachineController@update');
    Route::delete('/user_machines/{user_machine}', 'UserMachineController@destroy');
    Route::get('/user_machine_check', 'UserMachineController@UserMachineCheck');



    ////////////////////////////////////////Storage Begain///////////////////////////////////////

    /* Purchase Request */
    //<editor-fold>
    Route::get('purchase_requests', 'MaintenancePurchaseRequestController@index');
    Route::post('purchase_requests', 'MaintenancePurchaseRequestController@store');
    Route::post('purchase_requests/{maintenancePurchaseRequest}/addService', 'MaintenancePurchaseRequestController@addPurchaseRequestService');
    Route::post('purchase_requests/{maintenancePurchaseRequest}/save', 'MaintenancePurchaseRequestController@savePurchaseRequest');
    Route::post('purchase_requests/{maintenancePurchaseRequest}/approve', 'MaintenancePurchaseRequestController@approvePurchaseRequest');
    Route::post('purchase_requests/{maintenancePurchaseRequest}/upload', 'MaintenancePurchaseRequestController@uploadAttachment');
    Route::get('purchase_requests/{maintenancePurchaseRequest}', 'MaintenancePurchaseRequestController@show');
    Route::get('purchase_requests/{maintenancePurchaseRequest}/print', 'MaintenancePurchaseRequestController@printPurchaseRequest');
    Route::get('purchase_requests/{maintenancePurchaseRequest}/download', 'MaintenancePurchaseRequestController@downloadRequestAttachment');
    Route::delete('purchase_requests/{maintenancePurchaseRequest}', 'MaintenancePurchaseRequestController@destroy');
    Route::put('closePR/{maintenancePurchaseRequest}', 'MaintenancePurchaseRequestController@closePurchaseRequest');
    //</editor-fold>

    /* Purchase Request Items */
    //<editor-fold>
    Route::post('purchase_requests/{maintenance_request}/addItem', 'MaintenancePurchaseRequestItemsController@addPurchaseRequestItem');
//    Route::post('purchase_requests/get_last_entry', 'MaintenancePurchaseRequestController@getLastEntry');
    Route::delete('PurchaseRequestItem/{maintenance_request_item}', 'MaintenancePurchaseRequestItemsController@deleteItem');

    Route::post('purchase_requests/{maintenancePurchaseRequest}/addService', 'MaintenancePurchaseRequestServicesController@addPurchaseRequestService');
    Route::delete('PurchaseRequestService/{maintenance_request_service}', 'MaintenancePurchaseRequestServicesController@deleteService');
    Route::get('get_request_machine/{request}' , 'MaintenancePurchaseRequestServicesController@getRequestMachine');
    //</editor-fold>

    /* Purchase Invoices */
    //<editor-fold>
    Route::get('Invoices', 'MaintenanceInvoicesController@index');
    Route::post('Invoices', 'MaintenanceInvoicesController@store');
    Route::get('Invoices/{purchaseInvoice}/edit', 'MaintenanceInvoicesController@edit');
    Route::post('Invoices/{purchaseInvoice}/save', 'MaintenanceInvoicesController@savePurchaseInvoice');
    Route::get('Invoices/{purchaseInvoice}', 'MaintenanceInvoicesController@show');
    Route::get('Invoices/{purchaseInvoice}/print', 'MaintenanceInvoicesController@printInvoice');
    Route::put('Invoices/{purchaseInvoice}', 'MaintenanceInvoicesController@update');
    Route::get('Invoices/{purchaseInvoice}/download', 'MaintenanceInvoicesController@downloadInvoiceAttachment');
    Route::delete('Invoices/{purchaseInvoice}', 'MaintenanceInvoicesController@destroy');
    Route::post('Invoices/{purchaseInvoice}/approve', 'MaintenanceInvoicesController@approveMaintenanceInvoice');
    //</editor-fold>

    /* Purchase Invoices Entries */
    //<editor-fold>
    Route::post('Invoices/{purchaseInvoice}/addItem', 'MaintenanceEntriesController@addInvoiceItem');
    Route::delete('Invoices/{invoiceItem}/deleteItem', 'MaintenanceEntriesController@deleteInvoiceItem');
    Route::post('shelves/by/storage', 'MaintenanceEntriesController@getByStorage');

    Route::post('/Invoices/{purchaseInvoice}/addService', 'MaintenanceServiceInvoiceController@addInvoiceService');
    Route::delete('Invoices/{invoiceService}/deleteService', 'MaintenanceServiceInvoiceController@deleteInvoiceService');

    //</editor-fold>

    /* Store Items Allocation  */
    //<editor-fold>
    Route::get('entries', 'MaintenanceEntriesController@index');
    Route::post('entries/details/{entry}', 'MaintenanceEntriesController@show');
    //</editor-fold>

    /* Issue Orders */
    //<editor-fold>
    Route::get('IssueOrders', 'MaintenanceIssueOrdersController@index');
    Route::post('IssueOrders', 'MaintenanceIssueOrdersController@store');
    Route::get('IssueOrders/{issueOrder}', 'MaintenanceIssueOrdersController@show');
    Route::get('IssueOrders/{issueOrder}/download', 'MaintenanceIssueOrdersController@downloadOrderAttachment');
    Route::delete('IssueOrders/{issueOrder}', 'MaintenanceIssueOrdersController@destroy');


    Route::get('orderPaperSerial', 'MaintenanceIssueOrdersController@orderPaperSerial');
    Route::get('orderPaperSerialItems/{serial}', 'MaintenanceIssueOrdersController@orderPaperSerialItem');
    //</editor-fold>

    /* Store Items Quantities */
    //<editor-fold>
    Route::get('StoreItemQuantities/{storeItem}/newEntry', 'MaintenanceIssuesController@addNewQuantity');
    Route::get('StoreItemQuantities/{storeItem}/newIssue', 'MaintenanceIssuesController@issueFreeQuantity');
    Route::get('StoreItemQuantities/{storeItemQuantity}/newReservedIssue', 'MaintenanceIssuesController@issueReservedQuantity');
    //</editor-fold>

    /* Store Items Issues */
    //<editor-fold>
    Route::post('issueFreeMaterial/{issueOrder}', 'MaintenanceIssuesController@issueTransactions');
    Route::post('serviceIssueFreeMaterial/{issueOrder}', 'MaintenanceServiceIssueController@serviceissueTransactions');

    Route::post('issueOrders/{issueOrder}/save', 'MaintenanceIssuesController@issuesSaved');
    Route::delete('issueFreeMaterial/{issue}', 'MaintenanceIssuesController@removeIssue');
    Route::delete('issueFreeService/{issue}', 'MaintenanceServiceIssueController@removeServiceIssue');
    //</editor-fold>

    /* Store Items Allocation  */
    //<editor-fold>
    Route::get('allocations', 'MaintenanceAllocationsController@index');
    Route::post('allocation/transactions/{allocation}', 'MaintenanceAllocationsController@show');
    Route::post('allocate/{entry}', 'MaintenanceAllocationsController@allocationTransactions');
    Route::post('deallocate/{allocation}', 'MaintenanceAllocationsController@deAllocationTransactions');
    Route::delete('delete/allocation/{allocation}', 'MaintenanceAllocationsController@removeAllocation');
    //</editor-fold>

    /* AJAX Requests */
    //<editor-fold>
    Route::post('item_details', 'MaintenancePurchaseRequestController@getItemDetails');
    //</editor-fold>

    /* Reports Requests */
    //<editor-fold>


    //////////landing page to choose report type ///////////////
    Route::get('/reports', 'MaintenanceReportsController@index');
    //////////////////////Reports Report By Report///////////////////////
    Route::post('/entry_report', 'MaintenanceReportsController@entryReport');
    Route::post('/issue_report', 'MaintenanceReportsController@issueReport');
    Route::post('/supplier_report', 'MaintenanceReportsController@supplierReport');
    Route::post('/keeper_report', 'MaintenanceReportsController@keeperReport');
    Route::post('/accounting_report', 'MaintenanceReportsController@accountingReport');
    Route::post('/finantial_report', 'MaintenanceReportsController@finantialReport');

    Route::post('/machine_report', 'MaintenanceReportsController@machineReport');
    Route::post('/location_report', 'MaintenanceReportsController@locationReport');
    Route::post('/audit_report', 'MaintenanceReportsController@auditReport');
    Route::post('/order_paper_serial_report', 'MaintenanceReportsController@orderpaperSerialReport');





    Route::post('/items_report', 'MaintenanceReportsController@itemsReport');
    Route::post('/store_report', 'MaintenanceReportsController@storeReport');
    Route::post('/salesmen_report', 'MaintenanceReportsController@salesMenReport');
    Route::post('/quantity_report', 'MaintenanceReportsController@quantityDateReport');

    /* Job Order */
    //<editor-fold>
    Route::get('JobOrders', 'MaintenanceJobOrdersController@index');
    Route::post('JobOrders', 'MaintenanceJobOrdersController@store');
    Route::get('JobOrders/{card}', 'MaintenanceJobOrdersController@show');
    Route::get('JobOrders/{card}/edit', 'MaintenanceJobOrdersController@edit');
    Route::post('JobOrders/{card}/addHumanWork', 'MaintenanceJobOrdersController@addJobOrderWork');
    Route::delete('JobWork/{work}', 'MaintenanceJobOrdersController@deleteJobWork');
    Route::put('JobOrders/{card}/close', 'MaintenanceJobOrdersController@closeJobOrder');
    Route::post('JobOrders/{card}/save', 'MaintenanceJobOrdersController@saveJobOrder');
    Route::put('JobOrders/{card}', 'MaintenanceJobOrdersController@update');
    Route::get('JobOrders/{card}/download', 'MaintenanceJobOrdersController@downloadJobOrderAttachment');
    Route::post('JobOrders/{card}/upload', 'MaintenanceJobOrdersController@uploadJobOrderAttachment');
    Route::delete('JobOrders/{card}', 'MaintenanceJobOrdersController@destroy');
    Route::post('JobOrders/{card}/print', 'MaintenanceJobOrdersController@printJobOrder');
    //</editor-fold>

    //Maintenance request
    Route::get('/requests', 'MaintenanceRequestsController@index');
    Route::post('/requests', 'MaintenanceRequestsController@store');
    Route::get('/request/{maintenanceRequest}/edit', 'MaintenanceRequestsController@edit');
    Route::put('/request/{maintenanceRequest}', 'MaintenanceRequestsController@update');
    Route::get('/request/{maintenanceRequest}', 'MaintenanceRequestsController@show');
    Route::put('/request/accept/{maintenanceRequest}'  , 'MaintenanceRequestsController@acceptRequest');   //M-Engineer inspect labour Report, Accept Or Reject MaintenanceRequest
    Route::put('/request/finished/{maintenanceRequest}', 'MaintenanceRequestsController@finishedRequest'); //M-Engineer review Maintenance Performane and Finished JOb
    Route::put('/request/received/{maintenanceRequest}', 'MaintenanceRequestsController@receivedRequest'); //Forman Check and recieved work
    Route::put('/request/reopen/{maintenanceRequest}'  , 'MaintenanceRequestsController@reopenRequest');   //Production Enginner Manager Ropen Request if the machine still has any issues
    Route::put('/request/close/{maintenanceRequest}'   , 'MaintenanceRequestsController@closeRequest');    //System Enginner Manager Close Request only by mail request from High Managment Level or after time priod "0" the request closed automatically
    Route::get('/request/print/{maintenanceRequest}', 'MaintenanceRequestsController@printRequest');
    Route::get('request/{maintenanceRequest}/download', 'MaintenanceRequestsController@downloadRequestAttachment');
    Route::post('request/{maintenanceRequest}/upload', 'MaintenanceRequestsController@uploadRequestAttachment');
    Route::post('request/{maintenanceRequest}/addHumanWork', 'MaintenanceRequestsController@addJobOrderWork');
    Route::delete('request/JobWork/{work}', 'MaintenanceRequestsController@deleteJobWork');

    Route::delete('/request/{maintenanceRequest}', 'MaintenanceRequestsController@destroy');

    // Delete Worker


    /* Work Locations */
    //<editor-fold>
    Route::get('/locations', 'MaintenanceWorkLocationsController@index');
    Route::post('/location', 'MaintenanceWorkLocationsController@store');
    Route::get('/location/{location}/edit', 'MaintenanceWorkLocationsController@edit');
    Route::put('/location/{location}', 'MaintenanceWorkLocationsController@update');
    Route::delete('/location/{location}', 'MaintenanceWorkLocationsController@destroy');
    //</editor-fold>

    // Store User

    Route::get('/store_users', 'StoreUserController@index');
    Route::post('/store_users', 'StoreUserController@store');
    Route::delete('/store_users/{store_user}', 'StoreUserController@destroy');

    Route::get('/user_store_check', 'StoreUserController@StoreUserCheck');


   Route::get('/services' , 'MaintenanceServiceController@index');
   Route::get('/services/create' , 'MaintenanceServiceController@create');
   Route::post('/services' , 'MaintenanceServiceController@store');
    Route::get('/services/{service}', 'MaintenanceServiceController@show');
    Route::get('/services/{service}/edit' , 'MaintenanceServiceController@edit');
    Route::put('/services/{service}' , 'MaintenanceServiceController@update');
    Route::delete('/services/{service}' , 'MaintenanceServiceController@destroy');


    Route::post('/services/{service}/addServiceInvoice' , 'MaintenanceServiceController@addServiceInvoice');
    Route::delete('/services/{service}/{invoice}' , 'MaintenanceServiceController@deleteInvoice');
//    Route::get('/services/{service}/ServiceInvoice' , 'MaintenanceServiceController@ServiceInvoice');
    Route::get('/services/{invoice}/editServiceInvoice' , 'MaintenanceServiceController@editServiceInvoice');
    Route::put('/services/editServiceInvoice/{invoice}' , 'MaintenanceServiceController@updateServiceInvoice');

    Route::get('/services/addServiceInvoiceItem/{invoice}' ,'maintenanceServiceController@addServiceInvoiceItem');
    Route::post('/services/addServiceInvoice/{invoice}' ,'maintenanceServiceController@storeServiceInvoiceItem');




});
