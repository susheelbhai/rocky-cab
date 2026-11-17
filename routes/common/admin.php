<?php

use App\Http\Controllers\Common\Admin\AdminController;
use App\Http\Controllers\Common\Admin\FormsController;
use App\Http\Controllers\Common\Admin\PartnerController;
use App\Http\Controllers\Common\Admin\UserController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::name('forms.')->controller(FormsController::class)->prefix('forms')->group(function () {
            Route::get('/simple', 'simpleCreate')->name('simple');
            Route::get('/editor', 'editorCreate')->name('editor');
            Route::get('/date', 'dateCreate')->name('date');
            Route::get('/select', 'selectCreate')->name('select');
            Route::get('/file', 'fileCreate')->name('file');
            Route::get('/image', 'imageCreate')->name('image');
            Route::get('/other', 'otherCreate')->name('other');
            Route::get('/search', 'search')->name('search');

            Route::patch('/simple', 'storeSimpleForm')->name('simple.store');
            Route::patch('/editor', 'storeEditorForm')->name('editor.store');
            Route::get('/wizard', 'wizardForm')->name('wizard');
            Route::patch('/wizard', 'partialUpdateWizard')->name('wizard.partial_update');
            Route::patch('/wizard/store', 'submitWizard')->name('wizard.submit');
        });

        Route::middleware('role:Super Admin')->group(function () {
            Route::resource('/admin', AdminController::class);
        });
        Route::resource('/partner', PartnerController::class);
        Route::resource('/user', UserController::class);

        Route::post('two-factor/{role}/{id}/reset', 'App\Http\Controllers\Common\Admin\TwoFactorResetController')
            ->name('two-factor.reset');
    });
});
