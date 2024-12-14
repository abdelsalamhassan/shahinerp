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

use Modules\Production\Http\Controllers\TechnicalUploadRequestController;

Route::prefix('production')->middleware(['auth','isActive'])->group(function() {


    /*Tekla Files*/
    Route::get('/teklaFiles', 'TeklaFilesController@index')->name('teklaFile.index');
    Route::post('/teklaFiles', 'TeklaFilesController@store')->name('teklaFile.store');
    Route::get('/editTeklaFiles', 'TeklaFilesController@store')->name('teklaFile.edit');
    Route::delete('teklaFiles','TeklaFilesController@destroy')->name('teklaFile.delete');
    Route::get('teklaFiles/{file}/download','TeklaFilesController@downloadFile')->name('teklaFiles.download');

    /*  Piece Marks */
    Route::get('pieceMarks/getBuildingParts/{pieceMark}', 'PieceMarksController@getBuildingParts')->name('pieceMark.getBuildingParts');
    Route::get('pieceMarks' ,'PieceMarksController@index')->name('pieceMark.index');
    Route::post('pieceMarks' ,'PieceMarksController@store')->name('pieceMark.store');
    Route::get('pieceMarks/edit' ,'PieceMarksController@edit')->name('pieceMark.edit');
    Route::put('pieceMarks' ,'PieceMarksController@update')->name('pieceMark.update');
    Route::delete('pieceMarks' ,'PieceMarksController@destroy')->name('pieceMark.delete');
    Route::post('/pieceMarks/getByBuildingId/', 'PieceMarksController@getPieceMarksByBuilding')->name('pieceMark.byBuilding');
    Route::post('/pieces/getByMarkId/', 'PieceMarksController@getPieceRevisionByMarks')->name('piecesRevision.getByMarkId');

    Route::post('pieceMarks/{pieceMark}/assignPart' ,'PieceMarksController@addNewPart')->name('pieceMarks.assignPart');
    Route::post('partMarks/' ,'PieceMarksController@addNewPart')->name('partMarks.addNewPart');
    Route::delete('partMarks/{partID}' ,'PieceMarksController@destroyPart')->name('partMarks.destroyPart');
    Route::get('pieceMarks/getProjectMarks', 'PieceMarksController@getBuildingMarks')->name('getBuildingMarks');

    // Upload and Download Drawings
    Route::post('pieceMarkDrawings' ,'PieceMarksController@storeDrawing')->name('pieceMark.storeDrawing');
    Route::get('pieceMarks/drawing/{drawing}/', 'PieceMarksController@downloadDrawing')->name('pieceMarks.downloadDrawing');



    /*PartList Files*/
    Route::resource('partList', 'PartListFileController')->only(['index','store','show','destroy']);

   /*       Building Parts       */
    Route::get('/parts','BuildingPartController@index')->name('parts.index');
    Route::post('/parts','BuildingPartController@store')->name('parts.store');
    Route::get('/editParts' ,'BuildingPartController@edit')->name('parts.edit');
    Route::post('/updateParts', 'BuildingPartController@update')->name('parts.update');
    Route::delete('/parts/{partID}','BuildingPartController@destroy')->name('parts.destroy');

    /* Jobs */
    Route::get('jobs','JobsController@index')->name('jobs.index');
    Route::post('jobs','JobsController@store')->name('jobs.store');
    Route::get('editJob','JobsController@edit')->name('jobs.edit');
    Route::post('updateJob','JobsController@update')->name('jobs.update');
    Route::delete('deleteJob','JobsController@delete')->name('jobs.delete');
    Route::put('jobs/restore/{id}','JobsController@restore')->name('jobs.restore');

    /* Zones */
    Route::get('zones','ZonesController@index')->name('zone.index');
    Route::post('zones','ZonesController@store')->name('zone.store');
    Route::get('zones/edit','ZonesController@edit')->name('zone.edit');
    Route::put('zones','ZonesController@update')->name('zone.update');
    Route::delete('zones','ZonesController@delete')->name('zone.delete');
    Route::post('/zones/getByJobId/', 'ZonesController@getZonesByJob')->name('zones.byJob');
    Route::post('/zones/getByContractId/', 'ZonesController@getZonesByContract')->name('zones.byContract');
    Route::put('zones/restore/{id}','ZonesController@restore')->name('zone.restore');

    /* Buildings */
    Route::get('/buildings','BuildingsController@index')->name('buildings.index');
    Route::post('/building', 'BuildingsController@store')->name('building.store');
    Route::post('/buildings/getByZoneId/', 'BuildingsController@getBuildingsByZone')->name('buildings.byZone');
    Route::get('/building/edit', 'BuildingsController@edit')->name('building.edit');
    Route::delete('/building/destroy', 'BuildingsController@destroy')->name('building.destroy');
    Route::post('/building/update', 'BuildingsController@update')->name('building.update');
    Route::put('building/restore/{id}','BuildingsController@restore')->name('building.restore');

    /* ProfileNames */
    Route::get('profileNames','ProfileNamesController@index')->name('profileName.index');
    Route::post('profileNames','ProfileNamesController@store')->name('profileName.store');
    Route::get('profileNames/edit','ProfileNamesController@edit')->name('profileName.edit');
    Route::put('profileNames','ProfileNamesController@update')->name('profileName.update');
    Route::delete('profileNames','ProfileNamesController@destroy')->name('profileName.delete');

    /* ProfileSizes */
    Route::get('profileSizes','ProfileSizesController@index')->name('profileSizes.index');
    Route::post('profileSizes','ProfileSizesController@store')->name('profileSizes.store');
    Route::get('profileSizes/edit','ProfileSizesController@edit')->name('profileSizes.edit');
    Route::post('profileSizes/update','ProfileSizesController@update')->name('profileSizes.update');
    Route::delete('profileSizes/delete','ProfileSizesController@destroy')->name('profileSizes.delete');

    /* Foremen*/
    Route::get('foremen','FormenController@index')->name('foreman.index');
    Route::post('foremen','FormenController@store')->name('foreman.store');
    Route::get('editForemen/edit','FormenController@edit')->name('foreman.edit');
    Route::put('foremen','FormenController@update')->name('foreman.update');
    Route::delete('delForemen','FormenController@destroy')->name('foreman.delete');
    Route::get('foremen/areas','FormenController@getForemanAreas')->name('foreman.areas');
    Route::put('foremen/restore/{id}','FormenController@restore')->name('foreman.restore');

    /* QcStatuses */
    Route::get('/qcstatuses','QcStatusesController@index')->name('qcstatuses.index');
    Route::post('/qcstatuses', 'QcStatusesController@store')->name('qcstatuses.store');
    Route::get('/qcstatuses/{id}', 'QcStatusesController@edit')->name('qcstatuses.edit');
    Route::delete('/qcstatuses/destroy/{id}', 'QcStatusesController@destroy')->name('qcstatuses.destroy');
    Route::put('/qcstatuses/update/{id}', 'QcStatusesController@update')->name('qcstatuses.update');

    ////////////////Grade Route///////////////////////////////
    Route::get('/grades', 'GradeController@index');
    Route::post('/grades', 'GradeController@store')->name('grade.store');
    Route::get('/editGrade', 'GradeController@edit')->name('grade.edit');
    Route::post('/editGrade', 'GradeController@update')->name('grade.update');
    Route::delete('/deleteGrade', 'GradeController@destroy')->name('grade.destroy');

    /* Lengths */
    Route::get('lengths' ,'LengthsController@index')->name('length.index');
    Route::post('lengths' ,'LengthsController@store')->name('length.store');
    Route::get('lengths/edit' ,'LengthsController@edit')->name('length.edit');
    Route::put('lengths' ,'LengthsController@update')->name('length.update');
    Route::delete('lengths' ,'LengthsController@destroy')->name('length.delete');

    /*  Preparation   */
    Route::get('/preparation', 'PreparedPartsController@index')->name('preparation.index');
    Route::post('/preparation', 'PreparedPartsController@store')->name('preparation.store');
    Route::get('editPreparation' ,'PreparedPartsController@edit')->name('preparation.edit');
    Route::post('/updatePreparation', 'PreparedPartsController@update')->name('preparation.update');
    Route::delete('/deletePreparation', 'PreparedPartsController@destroy')->name('preparation.delete');


    Route::get('getProjectParts', 'PreparedPartsController@getBuildingParts')->name('getBuildingParts');
    Route::get('/preparedSummary', 'PreparedPartsController@preparedSummary')->name('preparedSummary');
    Route::post('/preparedSummary/details', 'PreparedPartsController@getDetailesByPartId')->name('preparedSummary.details');


    /* Pieces */
    Route::get('/pieces', 'PiecesController@index')->name('pieces.index');
    Route::get('/pieces/track' , 'PiecesController@trackPiece')->name('pieces.track');
    Route::post('/pieces/singlePiece' , 'PiecesController@store')->name('singlePiece.store');
    Route::post('/pieces/logs', 'PiecesController@getPieceLogs')->name('pieces.logs');
    Route::post('/pieces', 'PiecesController@getPieces')->name('pieces.get');
    Route::post('/pieces/completeAction','PiecesController@completeAction')->name('pieces.completeAction');
    Route::post('/pieces/completeQCAction','PiecesController@completeQCAction')->name('pieces.completeQCAction');
    Route::get('/pieces/{id}', 'PiecesController@edit')->name('pieces.edit');
    Route::put('/pieces/{piece}', 'PiecesController@update')->name('pieces.update');
    Route::delete('/pieces/{id}', 'PiecesController@destroy')->name('pieces.delete');

    // In the future we will make separate page for every status and this route for preparation for test that
//    Route::get('/preparationPieces', 'PiecesController@piecePreparationUpdate')->name('preparationPieces.preparation');

    /* Packing*/
    Route::get('/packing','PackingController@index')->name('packing.index');
    Route::post('/packing', 'PackingController@store')->name('packing.store');
    Route::get('/packing/{packing}', 'PackingController@edit')->name('packing.edit');
    Route::get('/packingItems/{packing}', 'PackingController@show')->name('packing.show');
    Route::post('/savePacking/{packing}', 'PackingController@savePacking')->name('packing.savePacking');
    Route::delete('/packing/destroy/{packing}', 'PackingController@destroy')->name('packing.destroy');
    Route::put('/packing/update/{packing}', 'PackingController@update')->name('packing.update');
    Route::get('/packing/editArrival/{id}', 'PackingController@editArrival')->name('packing.editArrival');
    Route::get('packing/download/{fileName}','PackingController@downloadFile')->name('packing.download');
    Route::post('/packingPieces', 'PackingController@showPieces')->name('packing.showPieces');
    Route::post('/addPackingPieces/{packing}', 'PackingController@savePackingPiece')->name('packingPiece.savePackingPiece');
    Route::delete('/packingPiece/{packing}/destroy/{piece}', 'PackingController@deletePiece')->name('packingPiece.deletePiece');

    Route::post('/accessory/getAccessoryByDate/', 'PackingController@getAccessoryByDate')->name('packing.accessoryByDate');

    Route::post('/addPackingAccessories/{packing}', 'PackingController@saveAccessory')->name('packingAccessories.saveAccessory');
    Route::delete('/packingAccessory/{packing}/destroy/{id}/{type}', 'PackingController@deleteAccessory')->name('packingAcessory.deleteAccessory');
    Route::post('/accessories/completeAccessoryQCAction','PiecesController@completeAccessoryQCAction')->name('accessories.completeAccessoryQCAction');

    Route::post('/addPackingSandwichPanel/{packing}', 'PackingController@saveSandwichPanel')->name('packingSandwichPanel.saveSandwichPanel');
    Route::delete('/packingSandwichPanel/{packing}/destroy/{id}', 'PackingController@deleteSandwichPanel')->name('packingSandwichPanel.deleteSandwichPanel');
    Route::post('/sandwichPanel/completeSandwichPanelQCAction','PiecesController@completeSandwichPanelQCAction')->name('sandwichPanel.completeSandwichPanelQCAction');

    // Storing Route
//    Route::post('/insertPacking/{packing}','PackingController@insertPacking')->name('storing.insertPacking'); // Insert packing to store
//    Route::post('/issuePacking/{packing}','PackingController@issuePacking')->name('storing.issuePacking');  // Issue packing from store
//    Route::post('/storingOutQcCheck/{packing}','PackingController@storingOutQcCheck')->name('storing.storingOutQcCheck');  // Issue packing from store


    /* Deliveries*/
    Route::get('/deliveries','DeliveryController@index')->name('deliveries.index');
    Route::post('/deliveries', 'DeliveryController@store')->name('deliveries.store');
    Route::get('/deliveries/{id}', 'DeliveryController@edit')->name('deliveries.edit');
    Route::get('/deliveries/details/{delivery}', 'DeliveryController@show')->name('deliveries.show');
    Route::get('/deliveries/{delivery}/packingItems/{packing}', 'DeliveryController@packingItems')->name('deliveries.packingItems');
    Route::post('/deliveries/packing/{delivery}', 'DeliveryController@addPackingDelivery')->name('deliveries.addPackingDelivery');
    Route::delete('/deliveries/{delivery}/destroyPacking/{packing}', 'DeliveryController@deletePacking')->name('deliveries.deletePacking');

    Route::post('/saveDelivery/{delivery}', 'DeliveryController@saveDelivery')->name('deliveries.saveDelivery');
    Route::delete('/deliveries/destroy/{id}', 'DeliveryController@destroy')->name('deliveries.destroy');
    Route::put('/deliveries/update/{id}', 'DeliveryController@update')->name('deliveries.update');
    Route::get('/deliveries/editArrival/{id}', 'DeliveryController@editArrival')->name('deliveries.editArrival');
    Route::put('/deliveries/updateArrival/{deliveries}', 'DeliveryController@updateArrival')->name('deliveries.updateArrival');
    Route::get('deliveries/download/{fileName}','DeliveryController@downloadFile')->name('deliveries.download');
    Route::get('deliveries/printDelivery/{delivery}','DeliveryController@printDelivery')->name('deliveries.printDelivery');
    Route::get('/deliveriesPieces/{delivery}','DeliveryPieceController@index')->name('deliveriesPieces.index');
    Route::post('/deliveriesPieces', 'DeliveryPieceController@showPieces')->name('deliveries.showPieces');
    Route::post('/addDeliveryPieces/{delivery}', 'DeliveryPieceController@store')->name('deliveryPiece.store');
    Route::delete('/deliveryPiece/{delivery}/destroy/{piece}', 'DeliveryPieceController@destroy')->name('deliveryPiece.destroy');

    Route::post('/addDeliveryAccessories/{delivery}', 'DeliveryAccessoriesController@store')->name('deliveryAccessories.store');
    Route::delete('/deliveryAccessory/{delivery}/destroy/{id}/{type}', 'DeliveryAccessoriesController@destroy')->name('deliveryAccessory.destroy');
    Route::post('/accessories/completeAccessoryQCAction','PiecesController@completeAccessoryQCAction')->name('accessories.completeAccessoryQCAction');

    Route::get('/packingDetails', 'DeliveryController@packingDetails')->name('deliveries.packingDetails');
    Route::post('/packingDetailsScan', 'DeliveryController@packingDetailsScan')->name('deliveries.packingDetailsScan');


    /* Retrieves */
    Route::get('retrieves','RetrievesController@index')->name('retrieves.index');
    Route::post('retrieves','RetrievesController@store')->name('retrieves.store');
    Route::get('retrieves/{retrieve}/edit','RetrievesController@edit')->name('retrieves.edit');
    Route::put('retrieves/{retrieve}','RetrievesController@update')->name('retrieves.update');
    Route::delete('retrieves/{retrieve}','RetrievesController@destroy')->name('retrieves.delete');
    Route::get('/retrieves/{file}/download','RetrievesController@downloadFile')->name('retrieves.download');
    Route::patch('retrieves/save/{retrieve}','RetrievesController@completedSaved')->name('completedSaved');
    Route::get('retrieves/{retrieve}/print','RetrievesController@print')->name('print');


    /*  Retrieve Pieces */
    Route::post('piecesRetrieves/deliveryPieces/','PiecesRetrievesController@getDeliveryPieces')->name('delivery.pieces');
    Route::get('piecesRetrieves/{retrieve}','PiecesRetrievesController@index')->name('piecesRetrieves.index');
    Route::post('piecesRetrieves/{retrieve}','PiecesRetrievesController@store')->name('piecesRetrieves.store');
    Route::put('piecesRetrieves/{pieceRetrieve}','PiecesRetrievesController@update')->name('piecesRetrieves.update');
    Route::delete('piecesRetrieves/{pieceRetrieve}','PiecesRetrievesController@destroy')->name('piecesRetrieves.delete');

    Route::post('/addRetrieveAccessories/{retrieve}', 'RetieveAccessoriesController@store')->name('retrieveAccessories.store');
    Route::delete('/retrieveAccessory/{retrieve}/destroy/{id}/{type}', 'RetieveAccessoriesController@destroy')->name('retrieveAccessory.destroy');

    Route::post('/addSandwich/{retrieve}', 'SandwichRetrievesController@store')->name('SandwichRetrieves.store');
    Route::delete('/deleteSandwich/{retrieve}/destroy/{id}/', 'SandwichRetrievesController@destroy')->name('SandwichRetrieves.destroy');


    /*        Production Dashboard       */
    //    Route::get('/{jobId?}', 'ProductionController@index');
    Route::get('/', 'ProductionController@index')->name('pieces.completed.byBuilding');

    /*        Reports        */
    Route::get('/reports','ReportController@index')->name('production.report');
    Route::post('/reports/qc','ReportController@QcReport')->name('report.qc');
    Route::post('/reports/foremen','ReportController@foremenReport')->name('report.foremen');
    Route::post('/reports/pieces','ReportController@piecesReport')->name('report.pieces');
    Route::post('/reports/piecesSummaryDetails','ReportController@piecesSummaryDetailsReport')->name('report.piecesSummaryDetails');
    Route::post('/reports/technical','ReportController@technicalReport')->name('report.technical');
    Route::post('/reports/technicalAllJobs','ReportController@technicalAllJobsReport')->name('report.technicalAllJobs');

    // calculate actual time for every status group by job
//    Route::get('calculateStatusDurations', 'ReportController@calculateStatusDurations')->name('report.calculateStatusDurations');
//    Route::get('calculateQCDuration', 'ReportController@calculateQCDuration')->name('report.calculateQCDuration');

    /*        Return Status Piece        */
    Route::get('/returnStatus','ReturnStatusPiecesController@index')->name('ReturnStatus.index');
    Route::post('/returnStatusPieces', 'ReturnStatusPiecesController@showPieces')->name('returnStatus.showPieces');
    Route::post('/returnStatus/edit','ReturnStatusPiecesController@editPieces')->name('returnStatus.editPieces');

    /* Technical Upload Request */
    Route::get('technicalUploadRequests', 'TechnicalUploadRequestController@index')->name('technicalUploadRequests.index');




});
