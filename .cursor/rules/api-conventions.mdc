# API Conventions

## Overview

The project provides a JSON API alongside the Inertia web app. API routes reuse the same controllers — the base `Controller` class detects `render_type` and returns JSON instead of Inertia responses. Authentication is via Laravel Sanctum bearer tokens.

## API Route Files

API route files live alongside web route files, suffixed with `_api.php`:

```
routes/{feature}/{role}_api.php
```

Examples:
- `routes/auth/admin_api.php`
- `routes/dashboard/admin_api.php`
- `routes/webpages/user_api.php`
- `routes/ecommerce/user_api.php`

## `routes/api.php` — Generated, Never Edit Manually

The `routes/api.php` file is **auto-generated** by `BasekitApiRouteGenerator` or `EcomApiRouteGenerator`. It wraps all `_api.php` requires inside a shared middleware group:

```php
<?php

use App\Http\Middleware\ApiExceptionHandler;
use App\Http\Middleware\SetApiRenderType;
use Illuminate\Support\Facades\Route;

Route::middleware([ApiExceptionHandler::class, SetApiRenderType::class])->prefix('api/v1')->group(function () {
    // Auth
    require __DIR__.'/auth/admin_api.php';
    require __DIR__.'/auth/user_api.php';
    // Dashboard
    require __DIR__.'/dashboard/admin_api.php';
    // ... etc
});
```

**Never edit `routes/api.php` directly.** Add your routes in the feature `_api.php` file and register them in the Publish class's `apiRouteRequires()`.

## Route File Structure

### Unauthenticated Endpoints (e.g. login)

```php
// Auth API routes use the same controllers as web (POST actions only).
Route::prefix('{role}')->name('api.{role}.')->group(function () {
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
});
```

### Authenticated Endpoints

```php
Route::prefix('{role}')->name('api.{role}.')->middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});
```

### Public Endpoints (no auth required)

```php
Route::prefix('user')->name('api.')->group(function () {
    Route::get('/', [HomePageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
});
```

## URL Prefix

All API endpoints live under `/api/v1/`:

| Role | URL prefix | Name prefix |
|------|-----------|-------------|
| Admin | `/api/v1/admin/` | `api.admin.` |
| User | `/api/v1/user/` or `/api/v1/` | `api.` or `api.user.` |
| Partner | `/api/v1/partner/` | `api.partner.` |
| Dealer | `/api/v1/dealer/` | `api.dealer.` |
| Distributor | `/api/v1/distributor/` | `api.distributor.` |
| Technician | `/api/v1/technician/` | `api.technician.` |

## Publish Class Integration

Every feature Publish class must declare its API routes:

```php
public function apiRouteRequires(): array
{
    return [
        "require __DIR__.'/feature/admin_api.php';",
        "require __DIR__.'/feature/user_api.php';",
    ];
}

public function apiTestPaths(): array
{
    return [
        $this->base('/tests/Api/Feature') => base_path('tests/Api/Feature'),
    ];
}
```

---

## API Tests

### Directory Structure

```
tests/Api/{Feature}/{Role}SmokeTest.php
tests/Api/Shared/
```

### Test Pattern — Smoke Tests

Every API route must have a smoke test that verifies:
1. The endpoint returns JSON (not HTML)
2. No stack traces or file paths are exposed
3. No exception class names leak

```php
<?php

use App\Models\Auth\Admin;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

function adminFeatureGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer ' . test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertAdminFeatureJson(\Illuminate\Testing\TestResponse $response, string $uri): void
{
    $content = $response->getContent();
    expect($content)->not->toContain('<!DOCTYPE html', "Endpoint {$uri} returned HTML");
    expect($content)->not->toContain('<html', "Endpoint {$uri} returned HTML");
    $json = json_decode($content, true);
    expect($json)->not->toBeNull("Endpoint {$uri} returned invalid JSON");
    expect($content)->not->toContain('"trace":', "Endpoint {$uri} exposed stack trace");
    expect($content)->not->toContain('/Users/', "Endpoint {$uri} exposed file paths");
    expect($content)->not->toContain('"exception":', "Endpoint {$uri} exposed exception class");
}

test('admin feature index returns valid JSON', function () {
    $response = adminFeatureGet('/api/v1/admin/feature');
    assertAdminFeatureJson($response, '/api/v1/admin/feature');
});
```

### Naming Conventions

| Role | Helper functions | File |
|------|-----------------|------|
| Admin | `admin{Feature}Get()`, `assertAdmin{Feature}Json()` | `AdminSmokeTest.php` |
| User | `user{Feature}Get()`, `assertUser{Feature}Json()` | `UserSmokeTest.php` |
| Dealer | `dealer{Feature}Get()`, `assertDealer{Feature}Json()` | `DealerSmokeTest.php` |
| Distributor | `distributor{Feature}Get()`, `assertDistributor{Feature}Json()` | `DistributorSmokeTest.php` |
| Technician | `technician{Feature}Get()`, `assertTechnician{Feature}Json()` | `TechnicianSmokeTest.php` |

### Token Creation Pattern

```php
// Always use createToken with role ability
$this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
$this->token = $this->user->createToken('user-token', ['role:user'])->plainTextToken;
$this->token = $this->dealer->createToken('dealer-token', ['role:dealer'])->plainTextToken;
```

### Shared Tests (`tests/Api/Shared/`)

Infrastructure tests that validate API behavior across all features:

| Test | Purpose |
|------|---------|
| `ApiAuthTest.php` | Login, logout, registration, token management |
| `ApiControllerResponseTest.php` | Controller `$this->render()` returns JSON |
| `ApiMiddlewareStackTest.php` | Middleware ordering and behavior |
| `FrontendKeyStrippingTest.php` | Frontend-only keys stripped from API responses |
| `PropertyTest.php` | Property-level API response assertions |
| `RenderJsonTest.php` | `render_type` detection and JSON rendering |
| `RespondHelperTest.php` | `$this->respond()` returns correct JSON structure |
| `ApiRespondReturnTypeTest.php` | Action methods on API routes use `RedirectResponse\|JsonResponse` when calling `$this->respond()` |

### phpunit.xml — Api Test Suite

When API is published, `phpunit.xml` includes an `Api` test suite:

```xml
<testsuite name="Api">
    <directory>tests/Api</directory>
</testsuite>
```

## Web + API Parity (MANDATORY)

Controllers are shared between web and API. **Whenever you add, change, or remove a route in `{role}.php`, make the same change in `{role}_api.php`** (same path, same controller action, same route name suffix). Also update the matching API smoke test under `tests/Api/{Feature}/`.

## Rules

1. **Always** create `_api.php` route files — never add API routes to web route files
2. **Always** register API routes in the Publish class via `apiRouteRequires()`
3. **Always** register API test paths in the Publish class via `apiTestPaths()`
4. **Never** edit `routes/api.php` directly — it's auto-generated
5. **Always** use `auth:sanctum` middleware for protected API endpoints
6. **Always** include the `Accept: application/json` header in API test requests
7. **Always** write a smoke test for every API endpoint verifying JSON response and no info leaks
8. **One test file per role** per feature: `AdminSmokeTest.php`, `UserSmokeTest.php`, etc.
9. API tests live in `tests/Api/{Feature}/` — never in `tests/Feature/`
10. Shared API infrastructure tests live in `tests/Api/Shared/`
11. **Always** type action methods that call `$this->respond()` as `RedirectResponse|JsonResponse` — see controller-conventions.md
12. **Always** keep `{role}.php` and `{role}_api.php` in sync — never web-only or API-only when the controller is shared
