<?php

use App\Http\Controllers\Common\Partner\NotificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('partner')->name('api.partner.')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notification.unread-count');
    Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notification.unread');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
    Route::get('/notification/{id}', [NotificationController::class, 'show'])->name('notification.show');
});
