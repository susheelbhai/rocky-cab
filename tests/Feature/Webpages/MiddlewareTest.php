<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

test('webpages public routes have web and HandleInertiaRequests middleware', function () {
    $routes = ['home', 'about', 'contact', 'newsletter', 'privacy', 'tnc', 'refund', 'faq'];

    foreach ($routes as $routeName) {
        $route = Route::getRoutes()->getByName($routeName);
        expect($route)->not->toBeNull("Route '{$routeName}' not found");

        $middleware = $route->middleware();
        expect($middleware)->toContain('web');
        expect(
            collect($middleware)->contains(fn ($m) => $m === HandleInertiaRequests::class || str_contains($m, 'HandleInertiaRequests'))
        )->toBeTrue("Route '{$routeName}' missing HandleInertiaRequests middleware");
    }
});
