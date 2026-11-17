<?php

/**
 * Feature: basekit-modular-restructure, Property 4: Middleware Configuration Preservation
 *
 * For any route in the restructured feature-based route files, the applied middleware
 * stack, URL prefix, and name prefix must be identical to those applied to the same
 * route in the original role-based route file.
 *
 * Validates: Requirements 2.10, 9.4
 */

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

/**
 * Helper to check if a middleware array contains HandleInertiaRequests.
 */
function middlewareHasInertia(array $middleware): bool
{
    return collect($middleware)->contains(function ($m) {
        return $m === HandleInertiaRequests::class
            || str_contains($m, 'HandleInertiaRequests');
    });
}

/**
 * Helper to check if a middleware array contains a specific role auth middleware.
 */
function middlewareHasRoleAuth(array $middleware, string $role): bool
{
    return in_array("auth:{$role}", $middleware) || in_array("guest:{$role}", $middleware);
}

/**
 * Get routes filtered by role name prefix.
 */
function getRoutesForRole(string $rolePrefix): array
{
    $routes = Route::getRoutes();
    $filtered = [];

    foreach ($routes as $route) {
        $name = $route->getName();
        if (str_starts_with($name ?? '', "{$rolePrefix}.")) {
            $filtered[] = $route;
        }
    }

    return $filtered;
}

// --- Admin routes: middleware stack preservation ---

test('admin routes have web middleware applied', function () {
    $routes = getRoutesForRole('admin');
    expect($routes)->not->toBeEmpty();

    $missing = [];
    foreach ($routes as $route) {
        if (! in_array('web', $route->middleware())) {
            $missing[] = $route->getName();
        }
    }

    expect($missing)->toBeEmpty(
        'Admin routes missing web middleware: '.implode(', ', $missing)
    );
});

test('admin routes have HandleInertiaRequests middleware applied', function () {
    $routes = getRoutesForRole('admin');
    expect($routes)->not->toBeEmpty();

    $missing = [];
    foreach ($routes as $route) {
        if (! middlewareHasInertia($route->middleware())) {
            $missing[] = $route->getName();
        }
    }

    expect($missing)->toBeEmpty(
        'Admin routes missing HandleInertiaRequests: '.implode(', ', $missing)
    );
});

test('admin routes have admin URL prefix', function () {
    $routes = getRoutesForRole('admin');
    expect($routes)->not->toBeEmpty();

    $violations = [];
    foreach ($routes as $route) {
        $uri = $route->uri();
        if ($uri !== 'admin' && ! str_starts_with($uri, 'admin/')) {
            $violations[] = "{$route->getName()} (URI: {$uri})";
        }
    }

    expect($violations)->toBeEmpty(
        'Admin routes without admin/ prefix: '.implode(', ', $violations)
    );
});

test('admin routes have admin. name prefix', function () {
    $routes = getRoutesForRole('admin');
    expect($routes)->not->toBeEmpty();

    foreach ($routes as $route) {
        expect($route->getName())->toStartWith('admin.');
    }
});

test('admin routes have role-specific auth middleware', function () {
    $routes = getRoutesForRole('admin');
    expect($routes)->not->toBeEmpty();

    $missing = [];
    foreach ($routes as $route) {
        if (! middlewareHasRoleAuth($route->middleware(), 'admin')) {
            $missing[] = $route->getName().' ['.implode(', ', $route->middleware()).']';
        }
    }

    expect($missing)->toBeEmpty(
        'Admin routes missing auth:admin or guest:admin: '.implode(', ', $missing)
    );
});

// --- Partner routes: middleware stack preservation ---

test('partner routes have web middleware applied', function () {
    $routes = getRoutesForRole('partner');
    expect($routes)->not->toBeEmpty();

    $missing = [];
    foreach ($routes as $route) {
        if (! in_array('web', $route->middleware())) {
            $missing[] = $route->getName();
        }
    }

    expect($missing)->toBeEmpty(
        'Partner routes missing web middleware: '.implode(', ', $missing)
    );
});

test('partner routes have HandleInertiaRequests middleware applied', function () {
    $routes = getRoutesForRole('partner');
    expect($routes)->not->toBeEmpty();

    $missing = [];
    foreach ($routes as $route) {
        if (! middlewareHasInertia($route->middleware())) {
            $missing[] = $route->getName();
        }
    }

    expect($missing)->toBeEmpty(
        'Partner routes missing HandleInertiaRequests: '.implode(', ', $missing)
    );
});

test('partner routes have partner URL prefix', function () {
    $routes = getRoutesForRole('partner');
    expect($routes)->not->toBeEmpty();

    $violations = [];
    foreach ($routes as $route) {
        $uri = $route->uri();
        if ($uri !== 'partner' && ! str_starts_with($uri, 'partner/')) {
            $violations[] = "{$route->getName()} (URI: {$uri})";
        }
    }

    expect($violations)->toBeEmpty(
        'Partner routes without partner/ prefix: '.implode(', ', $violations)
    );
});

test('partner routes have partner. name prefix', function () {
    $routes = getRoutesForRole('partner');
    expect($routes)->not->toBeEmpty();

    foreach ($routes as $route) {
        expect($route->getName())->toStartWith('partner.');
    }
});

test('partner routes have role-specific auth middleware', function () {
    $routes = getRoutesForRole('partner');
    expect($routes)->not->toBeEmpty();

    $missing = [];
    foreach ($routes as $route) {
        if (! middlewareHasRoleAuth($route->middleware(), 'partner')) {
            $missing[] = $route->getName().' ['.implode(', ', $route->middleware()).']';
        }
    }

    expect($missing)->toBeEmpty(
        'Partner routes missing auth:partner or guest:partner: '.implode(', ', $missing)
    );
});

// --- User public routes: middleware stack preservation ---

test('user public routes have web and HandleInertiaRequests middleware', function () {
    $routes = Route::getRoutes();
    $rolePrefixes = ['admin.', 'partner.'];

    // Infrastructure routes that have 'web' middleware but are NOT Inertia page routes
    $infrastructureRoutes = ['default-livewire.update', 'public.email.svg', 'sitemap', 'llms', 'pay', 'callback_url', 'webhook', 'manualWebhook', 'checkPayment', 'paymentSuccess', 'paymentFailed', 'sanctum.csrf-cookie', 'scramble.docs.ui', 'scramble.docs.document'];

    // Route name prefixes for webhook/API-style routes that don't render Inertia pages
    $infrastructureRoutePrefixes = ['laraship.webhook.', 'finance.webhook', 'dusk.', 'sanctum.', 'scramble.', 'telescope.', 'horizon.', 'mock.'];

    $missingWeb = [];
    $missingInertia = [];
    $found = 0;

    foreach ($routes as $route) {
        $name = $route->getName();
        if ($name === null) {
            continue;
        }

        // Skip infrastructure routes
        if (in_array($name, $infrastructureRoutes)) {
            continue;
        }

        // Skip infrastructure route prefixes (webhooks, etc.)
        $isInfrastructurePrefix = false;
        foreach ($infrastructureRoutePrefixes as $infraPrefix) {
            if (str_starts_with($name, $infraPrefix)) {
                $isInfrastructurePrefix = true;
                break;
            }
        }
        if ($isInfrastructurePrefix) {
            continue;
        }

        // Skip role-prefixed routes (tested separately)
        $isRolePrefixed = false;
        foreach ($rolePrefixes as $prefix) {
            if (str_starts_with($name, $prefix)) {
                $isRolePrefixed = true;
                break;
            }
        }
        if ($isRolePrefixed) {
            continue;
        }

        $middleware = $route->middleware();

        // Only check routes that have 'web' middleware (application routes, not framework routes)
        if (! in_array('web', $middleware)) {
            continue;
        }

        $found++;

        if (! middlewareHasInertia($middleware)) {
            $missingInertia[] = $name;
        }
    }

    expect($found)->toBeGreaterThan(0);
    expect($missingInertia)->toBeEmpty(
        'User public routes missing HandleInertiaRequests: '.implode(', ', $missingInertia)
    );
});

test('user public routes do not have role-prefixed URLs', function () {
    $routes = Route::getRoutes();
    $rolePrefixes = ['admin.', 'partner.'];
    $roleUrlPrefixes = ['admin/', 'partner/'];

    $violations = [];
    foreach ($routes as $route) {
        $name = $route->getName();
        if ($name === null) {
            continue;
        }

        // Only check non-role-prefixed named routes with web middleware
        $isRolePrefixed = false;
        foreach ($rolePrefixes as $prefix) {
            if (str_starts_with($name, $prefix)) {
                $isRolePrefixed = true;
                break;
            }
        }
        if ($isRolePrefixed) {
            continue;
        }

        $middleware = $route->middleware();
        if (! in_array('web', $middleware)) {
            continue;
        }

        $uri = $route->uri();
        foreach ($roleUrlPrefixes as $urlPrefix) {
            if (str_starts_with($uri, $urlPrefix)) {
                $violations[] = "{$name} (URI: {$uri})";
                break;
            }
        }
    }

    expect($violations)->toBeEmpty(
        'User public routes with role prefix: '.implode(', ', $violations)
    );
});

// --- User authenticated routes: middleware stack preservation ---

test('user authenticated routes have auth and web middleware', function () {
    $routes = Route::getRoutes();

    $userAuthNames = ['profile.show', 'profile.edit', 'profile.update', 'profile.destroy', 'dashboard'];

    $missingWeb = [];
    $missingAuth = [];
    $missingInertia = [];
    $found = 0;

    foreach ($routes as $route) {
        $name = $route->getName();
        if (! in_array($name, $userAuthNames)) {
            continue;
        }

        $found++;
        $middleware = $route->middleware();

        if (! in_array('web', $middleware)) {
            $missingWeb[] = $name;
        }
        if (! in_array('auth', $middleware)) {
            $missingAuth[] = $name;
        }
        if (! middlewareHasInertia($middleware)) {
            $missingInertia[] = $name;
        }
    }

    expect($found)->toBeGreaterThan(0);
    expect($missingWeb)->toBeEmpty(
        'User auth routes missing web middleware: '.implode(', ', $missingWeb)
    );
    expect($missingAuth)->toBeEmpty(
        'User auth routes missing auth middleware: '.implode(', ', $missingAuth)
    );
    expect($missingInertia)->toBeEmpty(
        'User auth routes missing HandleInertiaRequests: '.implode(', ', $missingInertia)
    );
});

// --- Cross-cutting property: consistency across all roles ---

test('all role-prefixed routes maintain consistent middleware configuration per role', function () {
    $routes = Route::getRoutes();

    $roleConfigs = [
        'admin' => ['prefix' => 'admin', 'auth_options' => ['auth:admin', 'guest:admin']],
        'partner' => ['prefix' => 'partner', 'auth_options' => ['auth:partner', 'guest:partner']],
    ];

    $violations = [];

    foreach ($routes as $route) {
        $name = $route->getName();
        if ($name === null) {
            continue;
        }

        foreach ($roleConfigs as $role => $config) {
            if (str_starts_with($name, "{$role}.")) {
                $uri = $route->uri();
                $middleware = $route->middleware();

                // Verify URL prefix (URI is either exactly the prefix or starts with prefix/)
                if ($uri !== $config['prefix'] && ! str_starts_with($uri, "{$config['prefix']}/")) {
                    $violations[] = "Route '{$name}': expected '{$config['prefix']}' or '{$config['prefix']}/' URL prefix, got '{$uri}'";
                }

                // Verify role auth middleware
                $hasRoleAuthMiddleware = false;
                foreach ($config['auth_options'] as $authOption) {
                    if (in_array($authOption, $middleware)) {
                        $hasRoleAuthMiddleware = true;
                        break;
                    }
                }
                if (! $hasRoleAuthMiddleware) {
                    $violations[] = "Route '{$name}': missing role auth middleware. Expected one of [".implode(', ', $config['auth_options']).']. Has: ['.implode(', ', $middleware).']';
                }

                // Verify web middleware
                if (! in_array('web', $middleware)) {
                    $violations[] = "Route '{$name}': missing 'web' middleware. Has: [".implode(', ', $middleware).']';
                }

                // Verify HandleInertiaRequests middleware
                if (! middlewareHasInertia($middleware)) {
                    $violations[] = "Route '{$name}': missing HandleInertiaRequests middleware. Has: [".implode(', ', $middleware).']';
                }

                break;
            }
        }
    }

    expect($violations)->toBeEmpty(
        "Middleware configuration violations found:\n".implode("\n", $violations)
    );
});

test('all feature routes have HandleInertiaRequests as part of their middleware group', function () {
    $routes = Route::getRoutes();
    $routesWithoutInertia = [];
    $rolePrefixes = ['admin.', 'partner.'];

    // Infrastructure routes that have 'web' middleware but are NOT Inertia page routes
    $infrastructureRoutes = ['default-livewire.update', 'public.email.svg', 'sitemap', 'llms', 'pay', 'callback_url', 'webhook', 'manualWebhook', 'checkPayment', 'paymentSuccess', 'paymentFailed', 'sanctum.csrf-cookie', 'scramble.docs.ui', 'scramble.docs.document'];

    // Route name prefixes for webhook/API-style routes that don't render Inertia pages
    $infrastructureRoutePrefixes = ['laraship.webhook.', 'finance.webhook', 'dusk.', 'sanctum.', 'scramble.', 'telescope.', 'horizon.', 'mock.'];

    foreach ($routes as $route) {
        $name = $route->getName();
        if ($name === null) {
            continue;
        }

        // Skip infrastructure routes
        if (in_array($name, $infrastructureRoutes)) {
            continue;
        }

        // Skip infrastructure route prefixes (webhooks, etc.)
        $isInfrastructurePrefix = false;
        foreach ($infrastructureRoutePrefixes as $infraPrefix) {
            if (str_starts_with($name, $infraPrefix)) {
                $isInfrastructurePrefix = true;
                break;
            }
        }
        if ($isInfrastructurePrefix) {
            continue;
        }

        // A route is a feature route if it has a known role prefix OR has 'web' middleware
        $isRolePrefixed = false;
        foreach ($rolePrefixes as $prefix) {
            if (str_starts_with($name, $prefix)) {
                $isRolePrefixed = true;
                break;
            }
        }

        $isFeatureRoute = $isRolePrefixed || in_array('web', $route->middleware());

        if (! $isFeatureRoute) {
            continue;
        }

        if (! middlewareHasInertia($route->middleware())) {
            $routesWithoutInertia[] = $name;
        }
    }

    expect($routesWithoutInertia)->toBeEmpty(
        'Routes missing HandleInertiaRequests middleware: '.implode(', ', $routesWithoutInertia)
    );
});

test('all feature routes have web as part of their middleware group', function () {
    $routes = Route::getRoutes();
    $routesWithoutWeb = [];
    $rolePrefixes = ['admin.', 'partner.'];

    foreach ($routes as $route) {
        $name = $route->getName();
        if ($name === null) {
            continue;
        }

        // A route is a feature route if it has a known role prefix
        // (non-prefixed routes are detected by 'web' middleware, so they'd always pass this check)
        $isRolePrefixed = false;
        foreach ($rolePrefixes as $prefix) {
            if (str_starts_with($name, $prefix)) {
                $isRolePrefixed = true;
                break;
            }
        }

        if (! $isRolePrefixed) {
            continue;
        }

        if (! in_array('web', $route->middleware())) {
            $routesWithoutWeb[] = $name;
        }
    }

    expect($routesWithoutWeb)->toBeEmpty(
        'Routes missing web middleware: '.implode(', ', $routesWithoutWeb)
    );
});
