<?php

use App\Http\Controllers\Blog\Admin\BlogController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('api.admin.')->middleware(['auth:sanctum'])->group(function () {
    Route::resource('/blog', BlogController::class);
    Route::post('/blog/reorder', [BlogController::class, 'reorder'])->name('blog.reorder');
});
