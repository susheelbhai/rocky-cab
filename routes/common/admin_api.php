<?php

use App\Http\Controllers\Common\Admin\AdminController;
use App\Http\Controllers\Common\Admin\PartnerController;
use App\Http\Controllers\Common\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('api.admin.')->middleware(['auth:sanctum'])->group(function () {
    Route::middleware('role:Super Admin')->group(function () {
        Route::resource('/admin', AdminController::class)->except(['create', 'edit']);
    });
    Route::resource('/partner', PartnerController::class)->except(['create', 'edit']);
    Route::resource('/user', UserController::class)->except(['create', 'edit']);

    Route::post('two-factor/{role}/{id}/reset', 'App\Http\Controllers\Common\Admin\TwoFactorResetController')
        ->name('two-factor.reset');
});
