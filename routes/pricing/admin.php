<?php

use App\Http\Controllers\Pricing\Admin\PricingCategoryController;
use App\Http\Controllers\Pricing\Admin\PricingOrderController;
use App\Http\Controllers\Pricing\Admin\PricingPlanController;
use App\Http\Controllers\Pricing\Admin\PricingSubCategoryController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::post('/pricing-category/reorder', [PricingCategoryController::class, 'reorder'])->name('pricing-category.reorder');
        Route::resource('/pricing-category', PricingCategoryController::class);

        Route::post('/pricing-sub-category/reorder', [PricingSubCategoryController::class, 'reorder'])->name('pricing-sub-category.reorder');
        Route::resource('/pricing-sub-category', PricingSubCategoryController::class);

        Route::post('/pricing-plan/reorder', [PricingPlanController::class, 'reorder'])->name('pricing-plan.reorder');
        Route::resource('/pricing-plan', PricingPlanController::class);

        Route::post('/pricing-order/{id}/status', [PricingOrderController::class, 'updateStatus'])->name('pricing-order.status');
        Route::get('/pricing-order', [PricingOrderController::class, 'index'])->name('pricing-order.index');
        Route::get('/pricing-order/{id}', [PricingOrderController::class, 'show'])->name('pricing-order.show');
        Route::delete('/pricing-order/{pricingOrder}', [PricingOrderController::class, 'destroy'])->name('pricing-order.destroy');
    });
});
