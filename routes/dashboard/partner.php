<?php

use App\Http\Controllers\Auth\Partner\PasswordController;
use App\Http\Controllers\Dashboard\Partner\HomeController;
use App\Http\Controllers\Dashboard\Partner\ProfileController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('partner')->name('partner.')->middleware(['auth:partner'])->group(function () {
        Route::get('/', [HomeController::class, 'dashboard'])
            ->middleware(EmailVerification::verifiedMiddleware('partner'))
            ->name('dashboard');
    });

    Route::middleware('auth:partner')->prefix('partner')->name('partner.')->group(function () {
        Route::redirect('settings', '/settings/profile');

        Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('settings/profile/confirm-contact-change', [ProfileController::class, 'confirmContactChangeRequest'])
            ->middleware('throttle:6,1')
            ->name('profile.confirm-contact-change');
        Route::patch('settings/profile/cancel-contact-change', [ProfileController::class, 'cancelContactChangeRequest'])
            ->middleware('throttle:6,1')
            ->name('profile.cancel-contact-change');
        Route::patch('settings/profile/resend-contact-change', [ProfileController::class, 'resendContactChangeRequest'])
            ->middleware('throttle:6,1')
            ->name('profile.resend-contact-change');

        Route::middleware(EmailVerification::verifiedMiddleware('partner'))->group(function () {
            Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

            Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');

            Route::put('settings/password', [PasswordController::class, 'update'])
                ->middleware('throttle:6,1')
                ->name('password.update');

            Route::get('settings/appearance', function () {
                return Inertia::render('dashboard/partner/appearance');
            })->name('appearance.edit');

            TwoFactorAuth::webSettingsRoutes('partner');
        });
    });
});
