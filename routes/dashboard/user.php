<?php

use App\Http\Controllers\Dashboard\User\DashboardController;
use App\Http\Controllers\Dashboard\User\ProfileController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/confirm-contact-change', [ProfileController::class, 'confirmContactChangeRequest'])
            ->middleware('throttle:6,1')
            ->name('profile.confirm-contact-change');
        Route::patch('/profile/cancel-contact-change', [ProfileController::class, 'cancelContactChangeRequest'])
            ->middleware('throttle:6,1')
            ->name('profile.cancel-contact-change');
        Route::patch('/profile/resend-contact-change', [ProfileController::class, 'resendContactChangeRequest'])
            ->middleware('throttle:6,1')
            ->name('profile.resend-contact-change');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::middleware(EmailVerification::verifiedMiddleware('user'))->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
            TwoFactorAuth::webSettingsRoutes('user');
        });
    });
});
