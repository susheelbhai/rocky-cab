<?php

use App\Http\Controllers\Auth\Partner\PasswordController;
use App\Http\Controllers\Dashboard\Partner\HomeController;
use App\Http\Controllers\Dashboard\Partner\ProfileController;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('partner')->name('api.partner.')->middleware(['auth:sanctum'])->group(function () {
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
        Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');
        Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::put('settings/password', [PasswordController::class, 'update'])
            ->middleware('throttle:6,1')
            ->name('password.update');

        TwoFactorAuth::apiSettingsRoutes('partner');
    });
});
