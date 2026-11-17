<?php

use App\Http\Controllers\Webpages\User\DpdpConsentController;
use App\Http\Controllers\Webpages\User\HomePageController;
use App\Http\Controllers\Webpages\User\PageController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::get('/', [HomePageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::post('/contact', [PageController::class, 'contactSubmit']);
    if (config('subfeatures_webpages.newsletter.user', true)) {
        Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter');
    }
    Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('/tnc', [PageController::class, 'tnc'])->name('tnc');
    Route::get('/refund', [PageController::class, 'refund'])->name('refund');
    Route::get('/download-app', [PageController::class, 'downloadApp'])->name('download-app');
    Route::post('/dpdp-consent', [DpdpConsentController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('dpdp-consent.store');
    if (config('subfeatures_webpages.faq.user', true)) {
        Route::get('/faq', [PageController::class, 'faq'])->name('faq');
    }
});
