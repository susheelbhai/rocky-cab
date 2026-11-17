<?php

use App\Http\Controllers\Service\User\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('api.')->group(function () {
    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::get('/service/{slug}', [ServiceController::class, 'show'])->name('serviceDetail');
});
