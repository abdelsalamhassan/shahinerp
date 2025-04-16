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
        Route::post('/{job}/materials', [ScsJobController::class, 'storeMaterials'])->name('scsJob.materials.store');
        Route::delete('/{job}/materials/{material}', [ScsJobController::class, 'destroyMaterial'])->name('scsJob.materials.destroy');

        Route::get('/{job}/export-pdf', [ScsJobController::class, 'exportPdf'])->name('scsJob.exportPdf');
    /*
     // will update in the future to Regenerate PDF If need New updated Or Price
        Route::delete('/{job}/regenerate-pdf', [ScsJobController::class, 'exportPdf'])->name('scs.jobs.deletePdf');
    */
        Route::get('/{job}/export-estimate', [ScsJobController::class, 'exportEstimate'])->name('scsJob.exportEstimate');
        Route::get('/{job}/export-quote-fact', [ScsJobController::class, 'exportQuoteFact'])->name('scsJob.exportQuoteFact');

        Route::post('/{job}/upload-design-file', [ScsJobController::class, 'uploadDesignFile'])->name('scsJob.uploadDesignFile');

        Route::get('jobs/{job}/staad-analysis', 'ScsJobController@readStaadAnalysis')->name('scsJob.staadAnalysis');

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
    });

    Route::get('/get-materials/{category}', [ScsJobController::class, 'getMaterialsByCategory'])->name('scs.getMaterials');





});
