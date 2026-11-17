<?php

use App\Http\Controllers\Common\LookupController;
use Illuminate\Support\Facades\Route;

Route::prefix('lookup')->name('api.lookup.')->group(function () {
    Route::get('/app-config', [LookupController::class, 'appConfig'])->name('app-config');
    Route::get('/states', [LookupController::class, 'states'])->name('states');
    Route::get('/states/selectSource', [LookupController::class, 'stateSource'])->name('states.selectSource');
    Route::get('/states/search', [LookupController::class, 'stateSearch'])->name('states.search');
    Route::get('/branding', [LookupController::class, 'branding'])->name('branding');
    Route::get('/auth', [LookupController::class, 'auth'])->name('auth');
    Route::get('/faq-categories', [LookupController::class, 'faqCategories'])->name('faq-categories');
});
