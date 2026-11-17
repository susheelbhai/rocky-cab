<?php

use App\Http\Controllers\Pricing\User\PricingCheckoutController;
use App\Http\Controllers\Pricing\User\PricingController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    // Checkout (by plan id) — registered before the /pricing/{cat}/{sub} segments.
    Route::get('/checkout/{id}', [PricingCheckoutController::class, 'show'])->name('pricing.checkout');
    Route::post('/checkout/{id}', [PricingCheckoutController::class, 'store'])->name('pricing.checkout.store');

    // Public pricing page with path-segment slugs.
    Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
    Route::get('/pricing/{categorySlug}', [PricingController::class, 'category'])->name('pricing.category');
    Route::get('/pricing/{categorySlug}/{subSlug}', [PricingController::class, 'show'])->name('pricing.detail');
});
