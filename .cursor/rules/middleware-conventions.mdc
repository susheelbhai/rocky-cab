# Middleware Conventions

## Directory

All middleware lives in the shared code directory (NOT feature-organized):

```
src/Http/Middleware/{MiddlewareName}.php
```

Namespace: `App\Http\Middleware`

This is published to `app/Http/Middleware/` by the shared publish paths.

## Existing Middleware

| Middleware | Purpose |
|-----------|---------|
| `HandleInertiaRequests` | Shares Inertia data (auth, settings, flash) — applied per route file |
| `ShareDataMiddleware` | Shares global data (settings, menus, footer links) — wraps all routes in `web.php` |
| `SetApiRenderType` | Sets `render_type` to `json` for API requests |
| `ApiExceptionHandler` | Catches exceptions in API routes, returns JSON errors |
| `AddHstsHeader` | Adds HSTS security header to all responses |
| `AddContentSecurityPolicy` | Adds CSP header to all responses |
| `HandleAppearance` | Handles theme/appearance settings |

## Registration — `bootstrap/app.php`

Middleware is registered in `bootstrap/app.php` (Laravel 11+ style):

```php
->withMiddleware(function (Middleware $middleware) {
    // Global middleware (all requests)
    $middleware->append(AddHstsHeader::class);
    $middleware->append(AddContentSecurityPolicy::class);

    // Aliases (used in route files)
    $middleware->alias([
        'role' => RoleMiddleware::class,
        'permission' => PermissionMiddleware::class,
    ]);
})
```

**Never register middleware in a ServiceProvider.** Always use `bootstrap/app.php`.

## How Middleware Is Applied in Route Files

Route files apply middleware inline — each route file is self-contained:

```php
Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        // feature routes
    });
});
```

API routes use a different middleware set (defined in `routes/api.php`):

```php
Route::middleware([ApiExceptionHandler::class, SetApiRenderType::class])->prefix('api/v1')->group(function () {
    // API route requires
});
```

## When to Create New Middleware

Create middleware when you need logic that:
- Runs on EVERY request in a group (not just one controller)
- Transforms the request/response generically
- Guards access across multiple routes

**Do NOT create middleware for:**
- One-off logic — put it in the controller
- Feature-specific authorization — use Form Requests or Policies
- Data fetching — use the controller or a service

## Creating New Middleware

1. Create the class in `src/Http/Middleware/` (in package development mode: package source; otherwise the project file)
2. Register it in `bootstrap/app.php` (if global) or apply it inline in route files (if scoped)
3. The class is published to `app/Http/Middleware/` via `EcomSharedPublish` or `SharedPublish` (both include `$this->src('/Http/Middleware')`)

### Pattern

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MyCustomMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Before logic

        $response = $next($request);

        // After logic

        return $response;
    }
}
```

## Rules

1. **All** middleware lives flat in `src/Http/Middleware/` — no feature subdirectories
2. **Register** global middleware in `bootstrap/app.php` with `$middleware->append()`
3. **Apply** route-scoped middleware inline in the route file's middleware array
4. **Never** create per-feature ServiceProviders to register middleware
5. **Never** put business logic in middleware — keep it thin (guards, headers, transforms)
6. Both basekit and ecom shared publishes include `src/Http/Middleware` → the last publish wins for files with the same name
