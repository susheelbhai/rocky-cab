<?php

use App\Providers\FortifyServiceProvider;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController as FortifyAuthenticatedSessionController;

test('fortify default web routes are never registered', function () {
    $fortifyLogin = collect(Route::getRoutes())->first(function ($route) {
        return str_contains($route->getActionName(), FortifyAuthenticatedSessionController::class);
    });

    expect($fortifyLogin)->toBeNull();
});

test('fortify default routes stay disabled when render type is blade', function () {
    Fortify::$registersRoutes = true;

    config(['app.render_type' => 'blade']);

    $provider = new FortifyServiceProvider(app());
    $provider->register();

    expect(Fortify::$registersRoutes)->toBeFalse();
});
