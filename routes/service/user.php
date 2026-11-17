<?php

use App\Http\Controllers\Service\User\ServiceController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::get('/service/{slug}', [ServiceController::class, 'show'])->name('serviceDetail');
});
