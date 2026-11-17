<?php

use Illuminate\Support\Facades\Route;

test('auth route names are registered', function () {
    $expectedRoutes = [
        // Admin auth
        'admin.login',
        'admin.social.login',
        'admin.social.callback',
        'admin.password.request',
        'admin.password.email',
        'admin.password.reset',
        'admin.password.store',
        'admin.verification.notice',
        'admin.verification.verify',
        'admin.verification.send',
        'admin.password.confirm',
        'admin.logout',

        // Partner auth
        'partner.login',
        'partner.social.login',
        'partner.social.callback',
        'partner.password.request',
        'partner.password.email',
        'partner.password.reset',
        'partner.password.store',
        'partner.verification.notice',
        'partner.verification.verify',
        'partner.verification.send',
        'partner.password.confirm',
        'partner.logout',
    ];

    // User auth routes — only assert when they are published
    if (Route::has('login')) {
        $expectedRoutes = array_merge($expectedRoutes, [
            'register',
            'login',
            'social.login',
            'social.callback',
            'password.request',
            'password.email',
            'password.reset',
            'password.store',
            'verification.notice',
            'verification.verify',
            'verification.send',
            'password.confirm',
            'password.update',
            'logout',
        ]);
    }

    $registeredNames = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->toArray();

    $missing = array_diff($expectedRoutes, $registeredNames);
    expect($missing)->toBeEmpty(
        'Missing Auth route names: '.implode(', ', $missing)
    );
});
