<?php

use App\Http\Controllers\ComingSoonController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Support\ComingSoon;
use Illuminate\Support\Facades\Route;

if (ComingSoon::isActive()) {
    Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
        Route::any('{any?}', ComingSoonController::class)
            ->where('any', '^(?!newsletter$).*')
            ->name('coming-soon');
    });
}
