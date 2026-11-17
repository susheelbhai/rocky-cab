<?php

use Illuminate\Support\Facades\Route;

it('API route controllers never use redirect, back, Inertia::render, or view()', function () {
    $routes = Route::getRoutes();
    $violations = [];

    $forbidden = [
        'redirect(' => 'Uses redirect()',
        'back()' => 'Uses back()',
        'Inertia::render(' => 'Uses Inertia::render()',
        'return view(' => 'Uses view()',
    ];

    // Controllers that manually check render_type and handle both JSON + redirect
    $allowedMethods = [
        'App\Http\Controllers\Webpages\Admin\NotificationController@show',
        'App\Http\Controllers\Common\Partner\NotificationController@show',
        'App\Http\Controllers\Common\User\NotificationController@show',
    ];

    foreach ($routes as $route) {
        $uri = $route->uri();

        // Only check api/v1 routes
        if (! str_starts_with($uri, 'api/v1')) {
            continue;
        }

        $action = $route->getAction();

        // Skip closure-based routes
        if (! isset($action['controller'])) {
            continue;
        }

        $controllerAction = $action['controller'];

        // Parse "Controller@method"
        if (str_contains($controllerAction, '@')) {
            [$controller, $method] = explode('@', $controllerAction);
        } else {
            $controller = $controllerAction;
            $method = '__invoke';
        }

        if (! class_exists($controller) || ! method_exists($controller, $method)) {
            continue;
        }

        // Skip explicitly allowed methods that handle render_type manually
        if (in_array("{$controller}@{$method}", $allowedMethods)) {
            continue;
        }

        $reflection = new ReflectionMethod($controller, $method);
        $startLine = $reflection->getStartLine();
        $endLine = $reflection->getEndLine();
        $file = $reflection->getFileName();

        $lines = array_slice(file($file), $startLine - 1, $endLine - $startLine + 1);
        $body = implode('', $lines);

        foreach ($forbidden as $pattern => $message) {
            if (str_contains($body, $pattern)) {
                $methods = implode('|', $route->methods());
                $violations[] = "{$methods} {$uri} → {$controller}@{$method}: {$message}";
            }
        }
    }

    expect($violations)->toBeEmpty(
        "The following API controllers return non-JSON responses:\n".implode("\n", $violations)
    );
});
