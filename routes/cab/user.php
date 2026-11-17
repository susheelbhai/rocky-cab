<?php

use App\Http\Controllers\Cab\User\AsyncSearchController;
use App\Http\Controllers\Cab\User\BookingEnquiryController;
use App\Http\Controllers\Cab\User\CabRouteController;
use App\Http\Controllers\Cab\User\FareController;
use App\Http\Controllers\Cab\User\VehicleController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::get('/routes', [CabRouteController::class, 'index'])->name('cab.routes.index');
    Route::get('/routes/{slug}', [CabRouteController::class, 'show'])->name('cab.routes.show');
    Route::get('/fleet', [VehicleController::class, 'index'])->name('cab.fleet.index');
    Route::get('/fleet/{slug}', [VehicleController::class, 'show'])->name('cab.fleet.show');
    Route::get('/fares', [FareController::class, 'index'])->name('cab.fares');
    Route::post('/booking-enquiry', [BookingEnquiryController::class, 'store'])
        ->middleware('throttle:booking-enquiry')
        ->name('cab.booking.store');
    Route::prefix('async-search')->name('cab.async-search.')->group(function () {
        Route::get('/cities', [AsyncSearchController::class, 'cities'])->name('cities');
        Route::get('/vehicles', [AsyncSearchController::class, 'vehicles'])->name('vehicles');
    });
});
