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


use Modules\SCS\Http\Controllers\MaterialController;
use Modules\SCS\Http\Controllers\ScsCategoryMaterialController;
use Modules\SCS\Http\Controllers\SCSController;
use Modules\SCS\Http\Controllers\ScsJobController;
use Modules\SCS\Http\Controllers\ScsSwpPackingController;

Route::prefix('scs')->middleware(['auth', 'isActive'])->group(function () {
    Route::get('/', [SCSController::class, 'index']);

    Route::get('/dashboard', [SCSController::class, 'dashboard'])->name('scs.dashboard');

    Route::prefix('scsJobs')->group(function () {
        Route::get('/', [ScsJobController::class, 'index'])->name('scsJob.index');
        Route::post('/', [ScsJobController::class, 'store'])->name('scsJob.store');
        Route::get('/{job}/edit', [ScsJobController::class, 'edit'])->name('scsJob.edit');
        Route::put('/{job}', [ScsJobController::class, 'update'])->name('scsJob.update');
        Route::delete('/{job}', [ScsJobController::class, 'destroy'])->name('scsJob.destroy');
        Route::post('/{job}/close', [ScsJobController::class, 'close'])->name('scsJob.close');
        Route::get('/{job}/show', [ScsJobController::class, 'show'])->name('scsJob.show');
        Route::post('/{job}/materials', [ScsJobController::class, 'storeMaterials'])->name('scsJob.storeMaterials');
        Route::post('/{job}/packings', [ScsJobController::class, 'storePacking'])->name('scsJob.storePacking');
        Route::delete('/{job}/packings/{packing}', [ScsJobController::class, 'destroyPacking'])->name('scsJob.destroyPacking');
        Route::delete('/{job}/materials/{material}', [ScsJobController::class, 'destroyMaterial'])->name('scsJob.destroyMaterial');

        Route::get('/{job}/export-pdf', [ScsJobController::class, 'exportPdf'])->name('scsJob.exportPdf');
    /*
     // will update in the future to Regenerate PDF If need New updated Or Price
        Route::delete('/{job}/regenerate-pdf', [ScsJobController::class, 'exportPdf'])->name('scs.jobs.deletePdf');
    */
        Route::get('/{job}/export-estimate', [ScsJobController::class, 'exportEstimate'])->name('scsJob.exportEstimate');
        Route::get('/{job}/export-quote-fact', [ScsJobController::class, 'exportQuoteFact'])->name('scsJob.exportQuoteFact');

        Route::post('/{job}/upload-design-file', [ScsJobController::class, 'uploadDesignFile'])->name('scsJob.uploadDesignFile');

        Route::get('jobs/{job}/staad-analysis', 'ScsJobController@readStaadAnalysis')->name('scsJob.staadAnalysis');

        Route::post('scs-jobs/{job}/convert-to-job', [ScsJobController::class, 'convertToJob'])->name('scsJob.convertToJob');
        Route::post('scs-jobs/{job}/reopen', [ScsJobController::class, 'reopen'])->name('scsJob.reopen');

    });

    Route::prefix('scsCategoryMaterials')->group(function () {
        Route::get('/', [ScsCategoryMaterialController::class, 'index'])->name('scsCategoryMaterial.index');
        Route::post('/', [ScsCategoryMaterialController::class, 'store'])->name('scsCategoryMaterial.store');
        Route::get('/{category}/edit', [ScsCategoryMaterialController::class, 'edit'])->name('scsCategoryMaterial.edit');
        Route::put('/{category}', [ScsCategoryMaterialController::class, 'update'])->name('scsCategoryMaterial.update');
        Route::delete('/{category}', [ScsCategoryMaterialController::class, 'destroy'])->name('scsCategoryMaterial.destroy');
    });

    Route::prefix('materials')->group(function () {
        Route::get('/', [MaterialController::class, 'index'])->name('materials.index');
        Route::post('/', [MaterialController::class, 'store'])->name('materials.store');
        Route::get('/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
        Route::put('/{material}', [MaterialController::class, 'update'])->name('materials.update');
        Route::delete('/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
        Route::post('/import-price', [MaterialController::class, 'importPrice'])->name('materials.importPrice');
        Route::get('/{material}/price-history', [MaterialController::class, 'getPriceHistory'])->name('materials.priceHistory');




        Route::get('/web-plates', [MaterialController::class, 'webPlates'])->name('materials.web_plates');
        Route::get('/flanges', [MaterialController::class, 'flanges'])->name('materials.flanges');
        Route::get('/heavy-plates', [MaterialController::class, 'heavyPlates'])->name('materials.heavy_plates');
        Route::get('/connection-bolts-sds', [MaterialController::class, 'connectionBoltsSds'])->name('materials.connection_bolts_sds');
        Route::get('/hot-rolled-angles', [MaterialController::class, 'hotRolledAngles'])->name('materials.hot_rolled_angles');
        Route::get('/hot-rolled-tubes', [MaterialController::class, 'hotRolledTubes'])->name('materials.hot_rolled_tubes');
        Route::get('/hot-rolled-pipes', [MaterialController::class, 'hotRolledPipes'])->name('materials.hot_rolled_pipes');
        Route::get('/cf-z-sections', [MaterialController::class, 'cfZSections'])->name('materials.cf_z_sections');
        Route::get('/cf-c-sections', [MaterialController::class, 'cfCSections'])->name('materials.cf_c_sections');
        Route::get('/single-skin-sheeting-plain', [MaterialController::class, 'singleSkinSheetingPlain'])->name('materials.single_skin_sheeting_plain');
        Route::get('/single-skin-sheeting-ct', [MaterialController::class, 'singleSkinSheetingCt'])->name('materials.single_skin_sheeting_ct');
        Route::get('/swp', [MaterialController::class, 'swp'])->name('materials.swp');
        Route::get('/trims-flashing', [MaterialController::class, 'trimsFlashing'])->name('materials.trims_flashing');
        Route::get('/accessories', [MaterialController::class, 'accessories'])->name('materials.accessories');
        Route::get('/buyouts', [MaterialController::class, 'buyouts'])->name('materials.buyouts');
        Route::get('/skids', [MaterialController::class, 'skids'])->name('materials.skids');

    });

    Route::prefix('sandwich-panel')->group(function () {
        Route::get('/', [ScsSwpPackingController::class, 'index'])->name('swp.index');
        Route::post('/', [ScsSwpPackingController::class, 'store'])->name('swp.store');
        Route::get('/search', [ScsSwpPackingController::class, 'searchPanels'])->name('swp.search');
        Route::get('/{id}', [ScsSwpPackingController::class, 'show'])->name('swp.show');
        Route::post('/{id}', [ScsSwpPackingController::class, 'update'])->name('swp.update');
        Route::delete('/{id}', [ScsSwpPackingController::class, 'destroy'])->name('swp.destroy');
    });

    Route::get('/get-materials/{category}', [ScsJobController::class, 'getMaterialsByCategory'])->name('scsJob.getMaterialsByCategory');





});
