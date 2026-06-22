<?php

use Illuminate\Support\Facades\Route;
use NovinTech\AdminBuilder\Builders\TableBuilder\Http\Controllers\TableController;
use NovinTech\AdminBuilder\Builders\TableBuilder\Http\Controllers\ExportController;
use NovinTech\AdminBuilder\Builders\TableBuilderHttp\Controllers\ActionController;
use NovinTech\AdminBuilder\Builders\TableBuilder\Http\Controllers\BulkActionController;

Route::middleware(['web', 'auth'])->prefix('panel')->name('panel.')->group(function () {
    Route::post('/table/data', [TableController::class, 'getData'])->name('table.data')->middleware('throttle:60,1');
    Route::get('/table/export', [ExportController::class, 'export'])->name('table.export')->middleware('throttle:30,1');
    Route::post('/action/execute', [ActionController::class, 'execute'])->name('action.execute')->middleware('throttle:60,1');
    Route::post('/bulk-action', [BulkActionController::class, 'handle'])->name('bulk-action')->middleware('throttle:30,1');
});
