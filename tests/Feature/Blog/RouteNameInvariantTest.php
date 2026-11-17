<?php

use Illuminate\Support\Facades\Route;

test('blog route names are registered', function () {
    $expectedRoutes = [
        'admin.blog.index',
        'admin.blog.create',
        'admin.blog.store',
        'admin.blog.show',
        'admin.blog.edit',
        'admin.blog.update',
        'admin.blog.destroy',
        'blog.index',
        'blog.show',
        'blog.comment',
    ];

    $registeredNames = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->toArray();

    $missing = array_diff($expectedRoutes, $registeredNames);
    expect($missing)->toBeEmpty(
        'Missing Blog route names: '.implode(', ', $missing)
    );
});
