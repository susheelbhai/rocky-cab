<?php

use App\Http\Controllers\Blog\User\BlogController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');
    Route::post('/blog/comment/{id}', [BlogController::class, 'postComment'])->name('blog.comment');
});
