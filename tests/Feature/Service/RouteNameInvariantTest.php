<?php

use Illuminate\Support\Facades\Route;

test('service route names are registered', function () {
    $expectedRoutes = [
        'admin.service.index',
        'admin.service.create',
        'admin.service.store',
        'admin.service.show',
        'admin.service.edit',
        'admin.service.update',
        'admin.service.destroy',
        'services',
        'serviceDetail',
    ];

    $registeredNames = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->toArray();

    $missing = array_diff($expectedRoutes, $registeredNames);
    expect($missing)->toBeEmpty(
        'Missing Service route names: '.implode(', ', $missing)
    );
});
