<?php

use Illuminate\Support\Facades\Route;

test('common route names are registered', function () {
    $expectedRoutes = [
        // Admin - Forms
        'admin.forms.simple',
        'admin.forms.editor',
        'admin.forms.date',
        'admin.forms.select',
        'admin.forms.file',
        'admin.forms.image',
        'admin.forms.other',
        'admin.forms.search',
        'admin.forms.simple.store',
        'admin.forms.editor.store',
        'admin.forms.wizard',
        'admin.forms.wizard.partial_update',
        'admin.forms.wizard.submit',

        // Admin - Admin management
        'admin.admin.index',
        'admin.admin.create',
        'admin.admin.store',
        'admin.admin.show',
        'admin.admin.edit',
        'admin.admin.update',
        'admin.admin.destroy',

        // Admin - Partner management
        'admin.partner.index',
        'admin.partner.create',
        'admin.partner.store',
        'admin.partner.show',
        'admin.partner.edit',
        'admin.partner.update',
        'admin.partner.destroy',

        // Admin - User management
        'admin.user.index',
        'admin.user.create',
        'admin.user.store',
        'admin.user.show',
        'admin.user.edit',
        'admin.user.update',
        'admin.user.destroy',

        // Partner notifications
        'partner.notification.index',
        'partner.notification.show',

        // User notifications
        'notification.index',
        'notification.show',
    ];

    $registeredNames = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->toArray();

    $missing = array_diff($expectedRoutes, $registeredNames);
    expect($missing)->toBeEmpty(
        'Missing Common route names: '.implode(', ', $missing)
    );
});
