<?php

use App\Http\Controllers\Blog\Admin\BlogController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::resource('/blog', BlogController::class);
        Route::post('/blog/reorder', [BlogController::class, 'reorder'])->name('blog.reorder');
    });
});
