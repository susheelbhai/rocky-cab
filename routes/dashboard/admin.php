<?php

use App\Http\Controllers\Auth\Admin\PasswordController;
use App\Http\Controllers\Dashboard\Admin\HomeController;
use App\Http\Controllers\Dashboard\Admin\ProfileController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::get('/', [HomeController::class, 'dashboard'])
            ->middleware(EmailVerification::verifiedMiddleware('admin'))
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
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

        Route::middleware(EmailVerification::verifiedMiddleware('admin'))->group(function () {
            Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

            Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');

            Route::put('settings/password', [PasswordController::class, 'update'])
                ->middleware('throttle:6,1')
                ->name('password.update');

            Route::get('settings/appearance', [HomeController::class, 'appearance'])->name('appearance.edit');

            TwoFactorAuth::webSettingsRoutes('admin');
        });
    });
});
