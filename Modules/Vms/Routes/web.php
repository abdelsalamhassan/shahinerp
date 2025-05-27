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

Route::prefix('vms')->middleware(['auth','isActive'])->group(function() {
    Route::get('/', 'VmsController@index')->name('vmsHome');

	/*Vehicles Types*/
	//<editor-fold>
	Route::get('VehicleTypes','VehicleTypeController@index');
	Route::post('VehicleTypes','VehicleTypeController@store')->name('VehicleTypes.store');
    Route::get('editVehicleTypes','VehicleTypeController@edit')->name('VehicleTypes.edit');
    Route::put('updateVehicleTypes','VehicleTypeController@update')->name('VehicleTypes.update');
    Route::delete('deleteVehicleTypes','VehicleTypeController@destroy')->name('VehicleTypes.delete');
    //</editor-fold>

    /*Vehicles Trademarks*/
    //<editor-fold>
    Route::get('VehicleTrademarks','VehicleTrademarkController@index');
    Route::post('VehicleTrademarks','VehicleTrademarkController@store')->name('VehicleTrademarks.store');
    Route::get('editVehicleTrademarks','VehicleTrademarkController@edit')->name('VehicleTrademarks.edit');
    Route::put('VehicleTrademarks','VehicleTrademarkController@update')->name('VehicleTrademarks.update');
    Route::delete('deleteVehicleTrademarks','VehicleTrademarkController@destroy')->name('VehicleTrademarks.delete');
    //</editor-fold>

	/*Vehicles Models*/
    //<editor-fold>
	Route::get('VehicleModels','VehicleModelController@index');
	Route::post('VehicleModels','VehicleModelController@store')->name('VehicleModels.store');
    Route::get('editVehicleModels','VehicleModelController@edit')->name('VehicleModels.edit');
    Route::put('updateVehicleModels','VehicleModelController@update')->name('VehicleModels.update');
    Route::delete('deleteVehicleModels','VehicleModelController@destroy')->name('VehicleModels.delete');
    //</editor-fold>

	/*Vehicles Colors*/
    //<editor-fold>
	Route::get('VehicleColors','VehicleColorController@index')->name('vehicleColor.index');
	Route::post('VehicleColors','VehicleColorController@store')->name('vehicleColor.store');
    Route::get('VehicleColors/edit','VehicleColorController@edit')->name('vehicleColor.edit');
    Route::put('VehicleColors','VehicleColorController@update')->name('vehicleColor.update');
    Route::delete('VehicleColors','VehicleColorController@destroy')->name('vehicleColor.destroy');
    //</editor-fold>

	/*Vehicles Insurance Companies*/
    //<editor-fold>
	Route::get('VehicleInsuranceCompanies','VehicleInsuranceCompanyController@index')->name('vehicleInsuranceCompany.index');
	Route::post('VehicleInsuranceCompanies','VehicleInsuranceCompanyController@store')->name('vehicleInsuranceCompany.store');
    Route::get('VehicleInsuranceCompanies/edit','VehicleInsuranceCompanyController@edit')->name('vehicleInsuranceCompany.edit');
    Route::put('VehicleInsuranceCompanies','VehicleInsuranceCompanyController@update')->name('vehicleInsuranceCompany.update');
    Route::delete('VehicleInsuranceCompanies','VehicleInsuranceCompanyController@destroy')->name('vehicleInsuranceCompany.destroy');
    //</editor-fold>

	/*Vehicles Owners*/
    //<editor-fold>
	Route::get('VehicleOwners','VehicleOwnerController@index')->name('vehicleOwner.index');
	Route::post('VehicleOwners','VehicleOwnerController@store')->name('vehicleOwner.store');
    Route::get('VehicleOwners/edit','VehicleOwnerController@edit')->name('vehicleOwner.edit');
    Route::put('VehicleOwners','VehicleOwnerController@update')->name('vehicleOwner.update');
    Route::delete('VehicleOwners','VehicleOwnerController@destroy')->name('vehicleOwner.destroy');
    //</editor-fold>

	/*Vehicles Ownership Statuses*/
    //<editor-fold>
	Route::get('VehicleOwnershipStatuses','VehicleOwnershipStatusController@index')->name('vehicleOwnershipStatus.index');
	Route::post('VehicleOwnershipStatuses','VehicleOwnershipStatusController@store')->name('vehicleOwnershipStatus.store');
    Route::get('VehicleOwnershipStatuses/edit','VehicleOwnershipStatusController@edit')->name('vehicleOwnershipStatus.edit');
    Route::put('VehicleOwnershipStatuses','VehicleOwnershipStatusController@update')->name('vehicleOwnershipStatus.update');
    Route::delete('VehicleOwnershipStatuses','VehicleOwnershipStatusController@destroy')->name('vehicleOwnershipStatus.destroy');
    //</editor-fold>

    /*Vehicles Service Locations*/
    //<editor-fold>
    Route::get('VehicleServiceLocations','VehicleServiceLocationController@index')->name('vehicleServiceLocation.index');
    Route::post('VehicleServiceLocations','VehicleServiceLocationController@store')->name('vehicleServiceLocation.store');
    Route::get('VehicleServiceLocations/edit','VehicleServiceLocationController@edit')->name('vehicleServiceLocation.edit');
    Route::put('VehicleServiceLocations','VehicleServiceLocationController@update')->name('vehicleServiceLocation.update');
    Route::delete('VehicleServiceLocations','VehicleServiceLocationController@destroy')->name('vehicleServiceLocation.destroy');
    //</editor-fold>

    /*Vehicles Statuses*/
    //<editor-fold>
    Route::get('VehicleStatuses','VehicleStatusController@index')->name('vehicleStatus.index');
    Route::post('VehicleStatuses','VehicleStatusController@store')->name('vehicleStatus.store');
    Route::get('VehicleStatuses/edit','VehicleStatusController@edit')->name('vehicleStatus.edit');
    Route::put('VehicleStatuses','VehicleStatusController@update')->name('vehicleStatus.update');
    Route::delete('VehicleStatuses','VehicleStatusController@destroy')->name('vehicleStatus.destroy');
    //</editor-fold>

    /*Vehicles Classifications*/
    //<editor-fold>
    Route::get('VehicleClassifications','VehicleClassificationController@index');
    Route::post('VehicleClassifications','VehicleClassificationController@store')->name('VehicleClassifications.store');
    Route::get('VehicleClassifications/edit','VehicleClassificationController@edit')->name('VehicleClassifications.edit');
    Route::put('VehicleClassifications','VehicleClassificationController@update')->name('VehicleClassifications.update');
    Route::delete('VehicleClassifications','VehicleClassificationController@destroy')->name('VehicleClassifications.destroy');
    //</editor-fold>

    /*Vehicles Insurance Policies*/
    //<editor-fold>
    Route::get('VehicleInsurancePolicies','VehicleInsurancePolicyController@index')->name('vehicleInsurancePolicy.index');
    Route:: post('VehicleInsurancePolicies','VehicleInsurancePolicyController@store')->name('vehicleInsurancePolicy.store');
    Route::get('VehicleInsurancePolicies/edit','VehicleInsurancePolicyController@edit')->name('vehicleInsurancePolicy.edit');
    Route::put('VehicleInsurancePolicies','VehicleInsurancePolicyController@update')->name('vehicleInsurancePolicy.update');
    Route::delete('VehicleInsurancePolicies','VehicleInsurancePolicyController@destroy')->name('vehicleInsurancePolicy.destroy');
    //</editor-fold>

    /*Vehicles Insurance Policies*/
    //<editor-fold>
    Route::get('VehicleDrivers','VehicleDriverController@index');
    Route::post('VehicleDrivers','VehicleDriverController@store')->name('VehicleDrivers.store');
    Route::get('editVehicleDrivers','VehicleDriverController@edit')->name('VehicleDrivers.edit');
    Route::put('updateVehicleDrivers','VehicleDriverController@update')->name('VehicleDrivers.update');
    Route::delete('deleteVehicleDrivers','VehicleDriverController@destroy')->name('VehicleDrivers.delete');
    //</editor-fold>

    /*Vehicles Kye Types*/
    //<editor-fold>
    Route::get('VehicleKeyTypes','VehicleKeyTypeController@index');
    Route::post('VehicleKeyTypes','VehicleKeyTypeController@store')->name('VehicleKeyTypes.store');
    Route::get('editVehicleKeyTypes','VehicleKeyTypeController@edit')->name('VehicleKeyTypes.edit');
    Route::put('updateVehicleKeyTypes','VehicleKeyTypeController@update')->name('VehicleKeyTypes.update');
    Route::delete('deleteVehicleKeyTypes','VehicleKeyTypeController@destroy')->name('VehicleKeyTypes.delete');
    //</editor-fold>

    /*Vehicles Accessory Types*/
    //<editor-fold>
    Route::get('VehicleAccessoryTypes','VehicleAccessoryTypeController@index');
    Route::post('VehicleAccessoryTypes','VehicleAccessoryTypeController@store')->name('VehicleAccessoryTypes.store');
    Route::get('editVehicleAccessoryTypes','VehicleAccessoryTypeController@edit')->name('VehicleAccessoryTypes.edit');
    Route::put('updateVehicleAccessoryTypes','VehicleAccessoryTypeController@update')->name('VehicleAccessoryTypes.update');
    Route::delete('deleteVehicleAccessoryTypes','VehicleAccessoryTypeController@destroy')->name('VehicleAccessoryTypes.delete');
    //</editor-fold>

    /*Vehicles Attachment Types*/
    //<editor-fold>
    Route::get('VehicleAttachmentTypes','VehicleAttachmentTypeController@index');
    Route::post('VehicleAttachmentTypes','VehicleAttachmentTypeController@store')->name('VehicleAttachmentTypes.store');
    Route::get('editVehicleAttachmentTypes','VehicleAttachmentTypeController@edit')->name('VehicleAttachmentTypes.edit');
    Route::put('updateVehicleAttachmentTypes','VehicleAttachmentTypeController@update')->name('VehicleAttachmentTypes.update');
    Route::delete('deleteVehicleAttachmentTypes','VehicleAttachmentTypeController@destroy')->name('VehicleAttachmentTypes.delete');
    //</editor-fold>

    /*Vehicles Attachment Types*/
    //<editor-fold>
    Route::get('VehicleInsuranceTypes','VehicleInsuranceTypeController@index')->name('vehicleInsuranceType.index');
    Route::post('VehicleInsuranceTypes','VehicleInsuranceTypeController@store')->name('vehicleInsuranceType.store');
    Route::get('VehicleInsuranceTypes/edit','VehicleInsuranceTypeController@edit')->name('vehicleInsuranceType.edit');
    Route::put('VehicleInsuranceTypes','VehicleInsuranceTypeController@update')->name('vehicleInsuranceType.update');
    Route::delete('VehicleInsuranceTypes','VehicleInsuranceTypeController@destroy')->name('vehicleInsuranceType.destroy');
    //</editor-fold>

    /*Vehicles*/
    //<editor-fold>
    Route::get('Vehicles','VehicleController@index');
    Route::post('Vehicles','VehicleController@store')->name('Vehicle.store');

    Route::post('ExternalVehicles','VehicleController@storeExternal')->name('ExternalVehicle.storeExternal');
    Route::post('Vehicles/TrademarkModels','VehicleController@getVehicleTrademarkModels');
    Route::get('Vehicles/{vehicle}/edit','VehicleController@edit')->name('vehicle.edit');

    Route::get('ExternalVehicles/{vehicle}/editExternal','VehicleController@editExternal')->name('ExternalVehicle.editExternal');
    Route::put('Vehicles/{vehicle}','VehicleController@update');

    Route::put('ExternalVehicles/{vehicle}','VehicleController@updateExternal')->name('ExternalVehicle.updateExternal');

    Route::post('Vehicles/VehicleAttachments','VehicleController@getVehicleAttachments');
    Route::post('Vehicles/AddVehicleAttachment','VehicleController@addVehicleAttachment');
    Route::get('Vehicles/Download/{vehicle_attachment_id}','VehicleController@downloadVehicleAttachment');

    Route::post('Vehicles/VehicleAccessories','VehicleController@getVehicleAccessories');
    Route::post('Vehicles/AddVehicleAccessory','VehicleController@addVehicleAccessory');

    Route::post('Vehicles/VehicleKeys','VehicleController@getVehicleKeys');
    Route::post('Vehicles/AddVehicleKey','VehicleController@addVehicleKey');
    Route::delete('Vehicles/{vehicle}','VehicleController@destroy');
    
    
    Route::post('Vehicles/get_vehicles_data','VehicleController@getDataTable')->name('vehicles.datatable');



    /*Vehicles Authorizations*/
    //<editor-fold>
    Route::get('Authorizations','AuthorizationController@index');
    Route::post('Authorizations','AuthorizationController@store')->name('Authorizations.store');
    Route::get('Authorizations/{authorization}/edit','AuthorizationController@edit');
    Route::put('Authorizations/{authorization}','AuthorizationController@update')->name('Authorizations.update');
    Route::delete('Authorizations/{authorization}','AuthorizationController@destroy')->name('Authorizations.delete');
    Route::get('Authorizations/{authorization}/cancel','AuthorizationController@cancel')->name('Authorizations.cancel');
    //</editor-fold>


    /*Vehicles Data Reports*/
    //<editor-fold>
    Route::get('VehiclesReport','VehicleController@vehiclesReport');
    Route::post('VehiclesReport','VehicleController@exportVehicles');
    Route::get('EditVehicles','VehicleController@editVehiclesDataExcel');
    Route::post('UploadVehiclesDataFile','VehicleController@uploadVehiclesDataFile');
    Route::get('DownloadVehiclesDataFile/{dataFile}','VehicleController@downloadVehiclesDataFile');
    Route::get('ProcessVehiclesDataFile/{dataFile}','VehicleController@importVehiclesDataExcel');
    Route::delete('DeleteVehiclesDataFile/{dataFile}','VehicleController@deleteVehiclesDataFile');
    Route::get('ImportVehiclesData','VehicleController@editVehiclesDataExcel');
    //</editor-fold>






    /* Store Items Classifications */
    //<editor-fold>
    Route::get('StoreItemClassifications','StoreItemClassificationController@index');
    Route::post('StoreItemClassifications','StoreItemClassificationController@store')->name('StoreItemClassifications.store');
    Route::get('StoreItemClassifications/{storeItemClassification}/edit','StoreItemClassificationController@edit');
    Route::put('StoreItemClassifications/{storeItemClassification}','StoreItemClassificationController@update');
    Route::delete('StoreItemClassifications/{storeItemClassification}','StoreItemClassificationController@destroy')->name('StoreItemClassifications.delete');
    //</editor-fold>

    /* Store Items Trademarks */
    //<editor-fold>
    Route::get('StoreItemTrademarks','StoreItemTrademarkController@index');
    Route::post('StoreItemTrademarks','StoreItemTrademarkController@store')->name('StoreItemTrademarks.store');
    Route::get('StoreItemTrademarks/{storeItemTrademark}/edit','StoreItemTrademarkController@edit');
    Route::put('StoreItemTrademarks/{storeItemTrademark}','StoreItemTrademarkController@update');
    Route::delete('StoreItemTrademarks/{storeItemTrademark}','StoreItemTrademarkController@destroy')->name('StoreItemTrademarks.delete');;
    //</editor-fold>

    /* Store Items Units */
    //<editor-fold>
    Route::get('StoreItemUnits','StoreItemUnitController@index');
    Route::post('StoreItemUnits','StoreItemUnitController@store')->name('StoreItemUnits.store');
    Route::get('StoreItemUnits/{storeItemUnit}/edit','StoreItemUnitController@edit');
    Route::put('StoreItemUnits/{storeItemUnit}','StoreItemUnitController@update');
    Route::delete('StoreItemUnits/{storeItemUnit}','StoreItemUnitController@destroy')->name('StoreItemUnits.delete');
    //</editor-fold>

    /* Store Items Types */
    //<editor-fold>
    Route::get('StoreItemTypes','StoreItemTypeController@index');
    Route::post('StoreItemTypes','StoreItemTypeController@store')->name('StoreItemTypes.store');
    Route::get('StoreItemTypes/{storeItemType}/edit','StoreItemTypeController@edit');
    Route::put('StoreItemTypes/{storeItemType}','StoreItemTypeController@update');
    Route::delete('StoreItemTypes/{storeItemType}','StoreItemTypeController@destroy')->name('StoreItemTypes.delete');
    //</editor-fold>

    /* Store Purchase Requesters */
    //<editor-fold>
    Route::get('StorePurchaseRequesters','StorePurchaseRequesterController@index');
    Route::post('StorePurchaseRequesters','StorePurchaseRequesterController@store')->name('StorePurchaseRequesters.store');
    Route::get('StorePurchaseRequesters/{storePurchaseRequester}/edit','StorePurchaseRequesterController@edit');
    Route::put('StorePurchaseRequesters/{storePurchaseRequester}','StorePurchaseRequesterController@update');
    Route::delete('StorePurchaseRequesters/{storePurchaseRequester}','StorePurchaseRequesterController@destroy')->name('StorePurchaseRequesters.delete');
    //</editor-fold>

    /* Store Suppliers */
    //<editor-fold>
    Route::get('StoreSuppliers','StoreSupplierController@index');
    Route::post('StoreSuppliers','StoreSupplierController@store')->name('StoreSuppliers.store');
    Route::get('StoreSuppliers/{storeSupplier}/edit','StoreSupplierController@edit');
    Route::put('StoreSuppliers/{storeSupplier}','StoreSupplierController@update');
    Route::delete('StoreSuppliers/{storeSupplier}','StoreSupplierController@destroy')->name('StoreSupplier.delete');
    //</editor-fold>

    /* Store Items */
    //<editor-fold>
    Route::get('StoreItems','StoreItemController@index');
    Route::post('StoreItems','StoreItemController@store')->name('StoreItems.store');
    Route::get('StoreItems/{storeItem}/edit','StoreItemController@edit');
    Route::put('StoreItems/{storeItem}','StoreItemController@update');
    Route::delete('StoreItems/{storeItem}','StoreItemController@destroy')->name('StoreItems.delete');
    //</editor-fold>

    /* Purchase Request */
    //<editor-fold>
    Route::get('PurchaseRequests','PurchaseRequestController@index');
    Route::post('PurchaseRequests','PurchaseRequestController@store')->name('PurchaseRequests.store');
    Route::post('PurchaseRequests/{purchaseRequest}/addItem','PurchaseRequestController@addPurchaseRequestItem');
    Route::post('PurchaseRequests/{purchaseRequest}/addService','PurchaseRequestController@addPurchaseRequestService');
    Route::post('PurchaseRequests/{purchaseRequest}/save','PurchaseRequestController@savePurchaseRequest');
    Route::post('PurchaseRequests/{purchaseRequest}/approve','PurchaseRequestController@approvePurchaseRequest');
    Route::post('PurchaseRequests/{purchaseRequest}/upload','PurchaseRequestController@uploadAttachment');
    Route::get('PurchaseRequests/{purchaseRequest}','PurchaseRequestController@show');
    Route::get('PurchaseRequests/{purchaseRequest}/print','PurchaseRequestController@printPurchaseRequest');
    Route::get('PurchaseRequests/{purchaseRequest}/download','PurchaseRequestController@downloadRequestAttachment');
    Route::delete('PurchaseRequests/{purchaseRequest}','PurchaseRequestController@destroy');
    Route::delete('PurchaseRequestItem/{purchaseRequestItem}','PurchaseRequestController@deleteItem');
    Route::delete('PurchaseRequestService/{purchaseRequestService}','PurchaseRequestController@deleteService');
    //</editor-fold>

    /* Purchase Invoices */
    //<editor-fold>
    Route::get('PurchaseInvoices','PurchaseInvoiceController@index')->name('PurchaseInvoice.index');
    Route::post('PurchaseInvoices','PurchaseInvoiceController@store')->name('PurchaseInvoice.store');
    Route::get('PurchaseInvoices/{purchaseInvoice}/edit','PurchaseInvoiceController@edit')->name('PurchaseInvoice.edit');

    Route::post('PurchaseInvoices/{purchaseInvoice}/addItem','PurchaseInvoiceController@addPurchaseInvoiceItem')->name('PurchaseInvoice.addPurchaseInvoiceItem');
    Route::post('PurchaseInvoices/{purchaseInvoice}/addItemComp','PurchaseInvoiceController@addPurchaseInvoiceItemComp')->name('PurchaseInvoice.addPurchaseInvoiceItemComp');

    Route::post('PurchaseInvoices/{purchaseInvoice}/addService','PurchaseInvoiceController@addPurchaseInvoiceService')->name('PurchaseInvoice.addPurchaseInvoiceService');
    Route::post('PurchaseInvoices/{purchaseInvoice}/save','PurchaseInvoiceController@savePurchaseInvoice')->name('PurchaseInvoice.savePurchaseInvoice');

    Route::get('PurchaseInvoices/{purchaseInvoice}','PurchaseInvoiceController@show')->name('PurchaseInvoice.show');

    Route::post('PurchaseInvoices/{purchaseInvoice}', function() {
        if(Input::get('PurchaseInvoices/{purchaseInvoice}/save')) { 		$action = 'savePurchaseInvoice';}
        elseif(Input::get('PurchaseInvoices/{purchaseInvoice}/approve')) { 		$action = 'approvePurchaseInvoice'; 	}
        return App::make('PurchaseInvoiceController')->$action(); });

//    Route::post('PurchaseInvoices/{purchaseInvoice}/save','PurchaseInvoiceController@savePurchaseInvoice')->name('PurchaseInvoice.save');
//    Route::post('PurchaseInvoices/{purchaseInvoice}/approve','PurchaseInvoiceController@approvePurchaseInvoice')->name('PurchaseInvoice.approve');


    Route::put('PurchaseInvoices/{purchaseInvoice}','PurchaseInvoiceController@update')->name('PurchaseInvoice.update');
    Route::get('PurchaseInvoices/{purchaseInvoice}/download','PurchaseInvoiceController@downloadInvoiceAttachment')->name('PurchaseInvoice.downloadInvoiceAttachment');
    Route::delete('PurchaseInvoices/{purchaseInvoice}','PurchaseInvoiceController@destroy')->name('PurchaseInvoice.destroy');

    Route::delete('PurchaseInvoiceItem/{purchaseInvoiceItem}','PurchaseInvoiceController@deleteItem')->name('PurchaseInvoice.deleteItem');
    Route::delete('PurchaseInvoiceItemComp/{purchaseInvoiceItemComp}','PurchaseInvoiceController@deleteItemComp')->name('PurchaseInvoice.deleteItemComp');

    Route::delete('PurchaseInvoiceService/{purchaseInvoiceService}','PurchaseInvoiceController@deleteService')->name('PurchaseInvoice.deleteService');
    Route::post('PurchaseInvoices/{purchaseInvoice}/approve', 'PurchaseInvoiceController@approvePurchaseInvoice')->name('PurchaseInvoice.approvePurchaseInvoice');
    Route::post('PurchaseInvoices/{purchaseInvoice}/addDiscount', 'PurchaseInvoiceController@addInvoiceDiscount')->name('PurchaseInvoice.addInvoiceDiscount');
    Route::get('PurchaseInvoices/{purchaseInvoice}/removeDiscount', 'PurchaseInvoiceController@removeInvoiceDiscount')->name('PurchaseInvoice.removeInvoiceDiscount');
    //</editor-fold>

    /* Store Items Entries */
    //<editor-fold>
    Route::get('StoreItemEntries','StoreItemEntryController@index')->name('getStoreItemEntries');
    /*Route::post('StoreItemEntries','StoreItemEntryController@store');*///This Route Is Disabled Permanently
    Route::get('StoreItemEntries/{storeItemEntry}/download','StoreItemEntryController@downloadEntryAttachment');
    Route::get('StoreItemCompEntries/{storeItemCompEntry}/download','StoreItemEntryController@downloadCompEntryAttachment');
    Route::post('StoreItemEntries/{storeItemEntry}/upload','StoreItemEntryController@uploadEntryAttachment');
    Route::post('StoreItemCompEntries/{storeItemCompEntry}/upload','StoreItemEntryController@uploadCompEntryAttachment');
//    Route::get('StoreItemEntries/{storeItemEntry}/edit','StoreItemEntryController@edit');
//    Route::put('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@update');
    /*Route::delete('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@destroy');*///This Route Is Disabled Permanently
    /*Route::delete('StoreItemCompEntries/{storeItemCompEntry}','StoreItemEntryController@destroyComp');*///This Route Is Disabled Permanently
    //</editor-fold>

    /* Store Items Quantities */
    //<editor-fold>
    Route::get('StoreItemQuantities','StoreItemQuantityController@index')->name('getVehiclesStoreQuantities');
//    Route::post('StoreItemEntries','StoreItemEntryController@store');
    /*Route::get('StoreItemQuantities/{storeItem}/newEntry','StoreItemQuantityController@addNewQuantity');*///This Route Is Disabled Permanently
    Route::get('StoreItemQuantities/{storeItem}/newIssue','StoreItemQuantityController@issueFreeQuantity');
    Route::get('StoreItemQuantities/{storeItemQuantity}/newReservedIssue','StoreItemQuantityController@issueReservedQuantity');
//    Route::post('StoreItemEntries/{storeItemEntry}/upload','StoreItemEntryController@uploadEntryAttachment');
//    Route::get('StoreItemEntries/{storeItemEntry}/edit','StoreItemEntryController@edit');
//    Route::put('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@update');
//    Route::delete('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@destroy');
    //</editor-fold>


    /* Store Items Returns */
    // <editor-fold>
    Route::get('StoreItemReturns','StoreItemReturnController@index');
    Route::post('StoreItemReturns/ReturnFreeMaterial','StoreItemReturnController@returnFreeQuantity')->name('StoreItemReturns.returnFreeQuantity');
    Route::post('StoreItemReturns/ReturnReservedMaterial','StoreItemReturnController@returnReservedQuantity')->name('StoreItemReturns.returnReservedQuantity');
//    Route::post('StoreItemIssues/IssueFreeMaterial','StoreItemIssueController@issueFreeQuantity')->name('StoreItemIssues.issueFreeQuantity');
//    Route::post('StoreItemIssues/IssueReservedMaterial','StoreItemIssueController@issueReservedQuantity');
    Route::post('StoreItemReturns/{storeItemReturn}/upload','StoreItemReturnController@uploadReturnAttachment');
    Route::get('StoreItemReturns/{storeItemReturn}/download','StoreItemReturnController@downloadReturnAttachment')->name('StoreItemReturns.downloadReturnAttachment');


//    Route::post('StoreItemIssues/return','StoreItemIssueController@returnIssueQuantity');

//    Route::post('StoreItemEntries','StoreItemEntryController@store');
//    Route::get('StoreItemEntries/{storeItemEntry}/edit','StoreItemEntryController@edit');
//    Route::put('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@update');
    Route::delete('StoreItemReturns/{storeItemReturn}','StoreItemReturnController@destroy')->name('StoreItemReturns.destroy');
    // </editor-fold>


    /* Store Items Issues */
    //<editor-fold>
    Route::get('StoreItemIssues','StoreItemIssueController@index');
    Route::post('StoreItemIssues/IssueFreeMaterial','StoreItemIssueController@issueFreeQuantity')->name('StoreItemIssues.issueFreeQuantity');
    Route::post('StoreItemCompIssues/CompIssueFreeMaterial','StoreItemIssueController@issueFreeCompQuantity')->name('StoreItemCompIssues.issueFreeCompQuantity');
    Route::post('StoreItemIssues/IssueReservedMaterial','StoreItemIssueController@issueReservedQuantity');
    Route::post('StoreItemIssues/{storeItemIssue}/upload','StoreItemIssueController@uploadIssueAttachment');
    Route::post('StoreItemCompIssues/{storeItemCompIssue}/upload','StoreItemIssueController@uploadCompIssueAttachment');
    Route::get('StoreItemIssues/{storeItemIssue}/download','StoreItemIssueController@downloadIssueAttachment')->name('StoreItemIssues.downloadIssueAttachment');
    Route::get('StoreItemCompIssues/{storeItemCompIssue}/download','StoreItemIssueController@downloadCompIssueAttachment')->name('StoreItemCompIssues.downloadCompIssueAttachment');
//    Route::post('StoreItemIssues/return','StoreItemIssueController@returnIssueQuantity');
//    Route::post('StoreItemEntries','StoreItemEntryController@store');
//    Route::get('StoreItemEntries/{storeItemEntry}/edit','StoreItemEntryController@edit');
//    Route::put('StoreItemEntries/{storeItemEntry}','StoreItemEntryController@update');
    Route::delete('StoreItemIssues/{storeItemIssue}','StoreItemIssueController@destroy')->name('StoreItemIssues.destroy');
    Route::delete('StoreItemCompIssues/{storeItemCompIssue}','StoreItemIssueController@destroyComp')->name('StoreItemCompIssues.destroy');
    //</editor-fold>


    /*Traffic Violations Types*/
    //<editor-fold>
    Route::get('TrafficViolationTypes','TrafficViolationTypeController@index');
    Route::post('TrafficViolationTypes','TrafficViolationTypeController@store')->name('TrafficViolationTypes.store');
    Route::get('TrafficViolationTypes/{trafficViolationType}/edit','TrafficViolationTypeController@edit')->name('TrafficViolationTypes.edit');
    Route::put('TrafficViolationTypes/{trafficViolationType}','TrafficViolationTypeController@update')->name('TrafficViolationTypes.update');
    Route::delete('TrafficViolationTypes/{trafficViolationType}','TrafficViolationTypeController@destroy')->name('TrafficViolationTypes.delete');
    //</editor-fold>

    /*Traffic Violations*/
    //<editor-fold>
    Route::get('TrafficViolations','TrafficViolationController@index');
    Route::post('TrafficViolations','TrafficViolationController@store')->name('TrafficViolations.store');
    Route::get('TrafficViolations/{trafficViolation}/edit','TrafficViolationController@edit');
    Route::put('TrafficViolations/{trafficViolation}','TrafficViolationController@update');
    Route::delete('TrafficViolations/{trafficViolation}','TrafficViolationController@destroy')->name('TrafficViolations.delete');
    //</editor-fold>

    /*External Maintenance*/
    //<editor-fold>
    Route::get('ExternalMaintenance','VehicleMaintenanceServiceController@index');
    /*Route::post('ExternalMaintenance','VehicleMaintenanceServiceController@store');*///These Routes Is Disabled Permanently
    Route::post('ExternalMaintenance/GetServiceItems','VehicleMaintenanceServiceController@getPurchaseInvoiceServices');
    Route::get('ExternalMaintenance/{maintenanceService}/download','VehicleMaintenanceServiceController@downloadMaintenanceServiceAttachment');
    Route::post('ExternalMaintenance/{maintenanceService}/upload','VehicleMaintenanceServiceController@uploadMaintenanceServiceAttachment');
//    Route::get('ExternalMaintenance/{maintenanceService}/edit','VehicleMaintenanceServiceController@edit');
    Route::put('ExternalMaintenance','VehicleMaintenanceServiceController@update');
    /*Route::delete('ExternalMaintenance/{maintenanceService}','VehicleMaintenanceServiceController@destroy');*///This Route Is Disabled Permanently
    //</editor-fold>


    /* Purchase Invoices */
    //<editor-fold>
    Route::get('JobOrders','VehicleMaintenanceJobOrderController@index');
    Route::post('JobOrders','VehicleMaintenanceJobOrderController@store')->name('JobOrders.store');
    Route::get('JobOrders/{card}','VehicleMaintenanceJobOrderController@show');
    Route::get('JobOrders/{card}/edit','VehicleMaintenanceJobOrderController@edit');
    Route::post('JobOrders/{card}/addHumanWork','VehicleMaintenanceJobOrderController@addJobOrderWork');
    Route::post('JobOrders/{card}/close','VehicleMaintenanceJobOrderController@closeJobOrder');
    Route::post('JobOrders/{card}/save','VehicleMaintenanceJobOrderController@saveJobOrder');
    Route::put('JobOrders/{card}','VehicleMaintenanceJobOrderController@update');
    Route::get('JobOrders/{card}/download','VehicleMaintenanceJobOrderController@downloadJobOrderAttachment');
    Route::post('JobOrders/{card}/upload','VehicleMaintenanceJobOrderController@uploadJobOrderAttachment');
    Route::delete('JobOrders/{card}','VehicleMaintenanceJobOrderController@destroy')->name('JobOrders.delete');
    Route::delete('JobWork/{work}','VehicleMaintenanceJobOrderController@deleteJobWork');
    Route::post('JobOrders/{card}/print','VehicleMaintenanceJobOrderController@printJobOrder');
    //</editor-fold>


    // Vehicle Report

    Route::get('/reports' , 'VehicleReportController@index');
    Route::post('/entry_report' , 'VehicleReportController@entryReport');
    Route::post('/issue_report' , 'VehicleReportController@issueReport');
    Route::post('/maintenance-services_report' , 'VehicleReportController@maintenanceServicesReport');
    Route::post('/job_order_report' , 'VehicleReportController@JobOrderReport');
    Route::post('/quantity_report' , 'VehicleReportController@QuantityReport');
    Route::post('/compQuantity_report' , 'VehicleReportController@CompQuantityReport');

    Route::post('/vehicle_expenses_report' , 'VehicleReportController@VehicleExpensesReport');

   // Route::post('/supplier_report' , 'VehicleReportController@supplierReport');

    /*Worksop Open Balances*/
    //<editor-fold>
    Route::get('OpenBalances','VehicleController@openBalances');
    Route::post('OpenBalances','VehicleController@uploadOpenBalances');
    //</editor-fold>


    /*--------------    Start Trip Routes    ----------------*/

    /*--------------    Start Locations Routes    ----------------*/
    Route::get('locations','LocationController@index')->name('location.index');
    Route::post('locations','LocationController@store')->name('location.store');
    Route::get('locations/edit','LocationController@edit')->name('location.edit');
    Route::put('locations','LocationController@update')->name('location.update');
    Route::delete('locations','LocationController@destroy')->name('location.destroy');
    /*--------------    end Locations Routes      ----------------*/


    Route::get('tripRoutes','TripRouteController@index')->name('tripRoute.index');
    Route::post('tripRoutes','TripRouteController@store')->name('tripRoute.store');
    Route::get('tripRoutes/edit','TripRouteController@edit')->name('tripRoute.edit');
    Route::put('tripRoutes','TripRouteController@update')->name('tripRoute.update');
    Route::delete('tripRoutes', 'TripRouteController@destroy')->name('tripRoute.destroy');


    /*--------------     Start Routes Routes    ----------------*/
    Route::get('trips','TripController@index')->name('trip.index');
    Route::post('trips','TripController@store')->name('trip.store');
    Route::get('trips/{trip}','TripController@show')->name('trip.show');
    Route::get('trips/{trip}/edit','TripController@edit')->name('trip.edit');
    Route::delete('trips/{tripItem}/deleteItem', 'TripController@deleteItem')->name('trip.deleteItem');
    Route::delete('trips/{trip}', 'TripController@destroy')->name('trip.delete');
    Route::put('trips/{trip}','TripController@update')->name('trip.update');


    Route::post('trips/getProject','TripController@getProjects')->name('trips.getProject');
    Route::post('trips/totalCost','TripController@totalCost');
    Route::post('trips/{trip}/addTripItems','TripController@tripItem')->name('trip.addItem');

    Route::post('trips/{trip}/save','TripController@saveTrip');
    Route::get('trips/print/{trip}','TripController@printTrip');
    Route::post('trips/{trip}/upload','TripController@uploadTripAttachment');
    Route::get('trips/{trip}/download','TripController@downloadTripAttachment');
    /*--------------     end Routes Routes      ----------------*/


    /*--------------    End Trip Routes    ----------------*/


});