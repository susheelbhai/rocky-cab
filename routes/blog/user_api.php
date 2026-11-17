<?php

use App\Http\Controllers\Blog\User\BlogController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('api.')->group(function () {
    Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/blog/comment/{id}', [BlogController::class, 'postComment'])->name('blog.comment');
    });
});
