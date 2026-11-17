<?php

use App\Http\Controllers\Auth\User\AuthenticatedSessionController;
use App\Http\Controllers\Auth\User\NewPasswordController;
use App\Http\Controllers\Auth\User\PasswordController;
use App\Http\Controllers\Auth\User\PasswordResetLinkController;
use App\Http\Controllers\Auth\User\RegisteredUserController;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('api.')->group(function () {
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login');
    Route::post('login/otp/send', [AuthenticatedSessionController::class, 'sendOtp'])
        ->middleware('throttle:6,1')
        ->name('login.otp.send');
    Route::post('login/otp/verify', [AuthenticatedSessionController::class, 'verifyOtp'])
        ->middleware('throttle:6,1')
        ->name('login.otp.verify');
    Route::post('register', [RegisteredUserController::class, 'store'])->name('register');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
    TwoFactorAuth::apiChallengeRoutes('user');
});

Route::prefix('user')->name('api.')->middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    EmailVerification::apiRoutes('user');

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});
