<?php

use App\Http\Controllers\Webpages\User\DpdpConsentController;
use App\Http\Controllers\Webpages\User\HomePageController;
use App\Http\Controllers\Webpages\User\PageController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('api.')->group(function () {
    Route::get('/', [HomePageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::post('/contact', [PageController::class, 'contactSubmit']);
    Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter');
    Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('/tnc', [PageController::class, 'tnc'])->name('tnc');
    Route::get('/refund', [PageController::class, 'refund'])->name('refund');
    Route::get('/faq', [PageController::class, 'faq'])->name('faq');
    Route::post('/dpdp-consent', [DpdpConsentController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('dpdp-consent.store');
});
