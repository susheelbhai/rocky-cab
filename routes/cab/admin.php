<?php

use App\Http\Controllers\Cab\Admin\BookingEnquiryController;
use App\Http\Controllers\Cab\Admin\CabCityController;
use App\Http\Controllers\Cab\Admin\CabRouteController;
use App\Http\Controllers\Cab\Admin\FareEstimateController;
use App\Http\Controllers\Cab\Admin\VehicleController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::prefix('cab')->name('cab.')->group(function () {
            Route::resource('cities', CabCityController::class)->parameters(['cities' => 'id']);
            Route::post('cities/reorder', [CabCityController::class, 'reorder'])->name('cities.reorder');

            Route::resource('routes', CabRouteController::class)->parameters(['routes' => 'id']);
            Route::post('routes/reorder', [CabRouteController::class, 'reorder'])->name('routes.reorder');
            Route::put('routes/{id}/fares', [FareEstimateController::class, 'sync'])->name('routes.fares.sync');

            Route::resource('vehicles', VehicleController::class)->parameters(['vehicles' => 'id']);
            Route::post('vehicles/reorder', [VehicleController::class, 'reorder'])->name('vehicles.reorder');

            Route::get('enquiries', [BookingEnquiryController::class, 'index'])->name('enquiries.index');
            Route::get('enquiries/export', [BookingEnquiryController::class, 'export'])->name('enquiries.export');
            Route::get('enquiries/{id}', [BookingEnquiryController::class, 'show'])->name('enquiries.show');
            Route::patch('enquiries/{id}/status', [BookingEnquiryController::class, 'status'])->name('enquiries.status');
            Route::delete('enquiries/{id}', [BookingEnquiryController::class, 'destroy'])->name('enquiries.destroy');
        });
    });
});
