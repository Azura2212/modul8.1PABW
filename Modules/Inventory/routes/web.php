<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\InventoryController;
use Modules\Inventory\Http\Controllers\BarangSyncController;
use Modules\Inventory\Http\Controllers\BarangAjaxController;

Route::middleware(['auth'])->group(function () {

    Route::resource('inventory/sync', BarangSyncController::class)->names('inventory.sync');

    Route::prefix('inventory/ajax')->group(function() {
        Route::get('/', [BarangAjaxController::class, 'index'])->name('inventory.ajax.index');
        Route::get('/data', [BarangAjaxController::class, 'getData'])->name('inventory.ajax.data');
        Route::post('/store', [BarangAjaxController::class, 'store'])->name('inventory.ajax.store');
        Route::get('/{id}/edit', [BarangAjaxController::class, 'edit'])->name('inventory.ajax.edit');
        Route::delete('/{id}', [BarangAjaxController::class, 'destroy'])->name('inventory.ajax.destroy');
    });

});