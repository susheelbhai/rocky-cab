<?php

use Illuminate\Support\Facades\Route;

test('legacy slider routes are removed', function () {
    $routes = Route::getRoutes();

    foreach ([
        'admin.slider.index',
        'admin.slider.create',
        'admin.slider.store',
        'admin.slider.show',
        'admin.slider.edit',
        'admin.slider.update',
        'admin.slider.destroy',
    ] as $name) {
        expect($routes->getByName($name))
            ->toBeNull("Legacy route '{$name}' must not be registered.");
    }
});
