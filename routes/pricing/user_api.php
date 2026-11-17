<?php

use App\Http\Controllers\Pricing\User\PricingCheckoutController;
use App\Http\Controllers\Pricing\User\PricingController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('api.')->group(function () {
    Route::get('/checkout/{id}', [PricingCheckoutController::class, 'show'])->name('pricing.checkout');
    Route::post('/checkout/{id}', [PricingCheckoutController::class, 'store'])->name('pricing.checkout.store');

    Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
    Route::get('/pricing/{categorySlug}', [PricingController::class, 'category'])->name('pricing.category');
    Route::get('/pricing/{categorySlug}/{subSlug}', [PricingController::class, 'show'])->name('pricing.detail');
});
