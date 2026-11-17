<?php

use App\Http\Controllers\Service\Admin\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('api.admin.')->middleware(['auth:sanctum'])->group(function () {
    Route::resource('/service', ServiceController::class);
    Route::post('/service/reorder', [ServiceController::class, 'reorder'])->name('service.reorder');
});
