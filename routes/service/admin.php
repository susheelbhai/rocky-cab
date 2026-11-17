<?php

use App\Http\Controllers\Service\Admin\ServiceController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::resource('/service', ServiceController::class);
        Route::post('/service/reorder', [ServiceController::class, 'reorder'])->name('service.reorder');
    });
});
