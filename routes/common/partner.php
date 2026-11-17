<?php

use App\Http\Controllers\Common\Partner\NotificationController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('partner')->name('partner.')->middleware(['auth:partner'])->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notification.mark-all-read');
        Route::get('/notification/{id}', [NotificationController::class, 'show'])->name('notification.show');
    });
});
