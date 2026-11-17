<?php

use App\Http\Controllers\Auth\Partner\AuthenticatedSessionController;
use App\Http\Controllers\Auth\Partner\ConfirmablePasswordController;
use App\Http\Controllers\Auth\Partner\NewPasswordController;
use App\Http\Controllers\Auth\Partner\PasswordResetLinkController;
use App\Http\Controllers\Auth\Partner\SocialAuthController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('partner')->name('partner.')->group(function () {
        Route::middleware('guest:partner')->group(function () {

            Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');

            Route::post('login', [AuthenticatedSessionController::class, 'store']);

            Route::post('login/otp/send', [AuthenticatedSessionController::class, 'sendOtp'])
                ->middleware('throttle:6,1')
                ->name('login.otp.send');

            Route::post('login/otp/verify', [AuthenticatedSessionController::class, 'verifyOtp'])
                ->middleware('throttle:6,1')
                ->name('login.otp.verify');

            // Generic social OAuth routes
            Route::get('auth/{provider}', [SocialAuthController::class, 'redirectToProvider'])
                ->name('social.login');

            Route::get('auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback'])
                ->name('social.callback');

            Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
                ->name('password.request');

            Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
                ->name('password.email');

            Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
                ->name('password.reset');

            Route::post('reset-password', [NewPasswordController::class, 'store'])
                ->name('password.store');

            TwoFactorAuth::webChallengeRoutes('partner');
        });

        Route::middleware('auth:partner')->group(function () {
            EmailVerification::webRoutes('partner');

            Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
                ->name('password.confirm');

            Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

            Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
        });
    });
});
