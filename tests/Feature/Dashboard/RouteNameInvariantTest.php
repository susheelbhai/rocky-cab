<?php

use Illuminate\Support\Facades\Route;

test('dashboard route names are registered', function () {
    $expectedRoutes = [
        // Admin
        'admin.dashboard',
        'admin.profile.edit',
        'admin.profile.update',
        'admin.profile.destroy',
        'admin.password.edit',
        'admin.password.update',
        'admin.appearance.edit',
        'admin.two-factor.show',

        // Partner
        'partner.dashboard',
        'partner.profile.edit',
        'partner.profile.update',
        'partner.profile.destroy',
        'partner.password.edit',
        'partner.password.update',
        'partner.appearance.edit',
        'partner.two-factor.show',

        // User
        'dashboard',
        'profile.show',
        'profile.edit',
        'profile.update',
        'profile.destroy',
        'two-factor.show',
    ];

    $registeredNames = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->toArray();

    $missing = array_diff($expectedRoutes, $registeredNames);
    expect($missing)->toBeEmpty(
        'Missing Dashboard route names: '.implode(', ', $missing)
    );
});
