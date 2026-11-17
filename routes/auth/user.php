<?php

use App\Http\Controllers\Auth\User\AuthenticatedSessionController;
use App\Http\Controllers\Auth\User\ConfirmablePasswordController;
use App\Http\Controllers\Auth\User\NewPasswordController;
use App\Http\Controllers\Auth\User\PasswordController;
use App\Http\Controllers\Auth\User\PasswordResetLinkController;
use App\Http\Controllers\Auth\User\RegisteredUserController;
use App\Http\Controllers\Auth\User\SocialAuthController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('register', [RegisteredUserController::class, 'create'])
            ->name('register');

        Route::post('register', [RegisteredUserController::class, 'store']);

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

        TwoFactorAuth::webChallengeRoutes('user');
    });

    Route::middleware('auth')->group(function () {
        EmailVerification::webRoutes('user');

        Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
            ->name('password.confirm');

        Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

        Route::put('password', [PasswordController::class, 'update'])->name('password.update');

        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
            ->name('logout');
    });
});
