# Controller Conventions

## Directory Structure

Controllers are organized by **feature first**, with **role as a subdirectory**:

```
app/Http/Controllers/{Feature}/{Role}/
```

## Features

| Feature | Roles | Description |
|---------|-------|-------------|
| Auth | Admin, User, Partner | Authentication controllers |
| Blog | Admin, User | Blog CRUD and public display |
| Webpages | Admin, User | Static pages, FAQ, gallery, team, etc. |
| Product | Admin, User | Product CRUD and public catalog |
| Service | Admin, User | Service CRUD and public display |
| Dashboard | Admin, User, Partner | Home, profile, settings |
| Common | Admin, User, Partner | Admin CRUD, notifications, forms, utilities |

## Namespace Pattern

```php
namespace App\Http\Controllers\{Feature}\{Role};
```

Example: `App\Http\Controllers\Blog\Admin\BlogController`

## Rules

- Every controller belongs to exactly one feature
- The role subdirectory matches the auth guard (admin, user, partner)
- Shared base controller stays at `app/Http/Controllers/Controller.php`
- New controllers must be placed in the appropriate feature/role directory

## Response Pattern — MANDATORY

Controllers MUST use `$this->render()` for page responses and `$this->respond()` for action responses (store, update, destroy). These methods automatically handle JSON (API) vs redirect (web) based on the request's `render_type`.

**NEVER use `redirect()`, `back()`, `Redirect::route()`, or `return view()` directly in controllers.** The base `Controller` class provides render-type-aware helpers that work for both web (Inertia/Blade) and API (JSON) contexts.

### `$this->render(string $path, array $data)` — For displaying pages

```php
// ✅ Correct — renders Inertia component OR JSON based on render_type
return $this->render('blog/admin/index', compact('data'));

// ❌ Wrong — only works for web, breaks API
return Inertia::render('blog/admin/index', compact('data'));
return view('blog.admin.index', compact('data'));
```

### `$this->paginateOrRender(string $path, array $data, string $paginationKey = 'data')` — For paginated pages

Use instead of `$this->render()` on pages that support infinite scroll / load-more. Automatically returns JSON for AJAX requests (TSX infinite scroll) or renders the full page (normal browser request):

```php
// ✅ Correct — handles both full-page render and JSON for infinite scroll
return $this->paginateOrRender('blog/user/index', compact('data', 'paginationType'));

// ✅ Correct — custom pagination key when prop isn't named 'data'
return $this->paginateOrRender('stock/admin/warehouse/index', compact('warehouses', 'filters'), 'warehouses');

// ❌ Wrong — manual JSON guard (use paginateOrRender instead)
if ($request->wantsJson() && !$request->header('X-Inertia')) {
    return response()->json($data);
}
return $this->render('blog/user/index', compact('data'));
```

See `pagination-conventions` for full pagination setup (config, TSX component, Blade wrapper).

### `$this->respond(string $route, string $message, ...)` — For actions (store/update/destroy)

```php
// ✅ Correct — redirects for web, returns JSON for API
return $this->respond('admin.blog.index', 'Blog created successfully');

// ✅ Correct — redirect back
return $this->respond('back', 'Comment posted successfully');

// ✅ Correct — with data payload (returned in JSON mode)
return $this->respond('admin.blog.index', 'Blog created', ['id' => $blog->id]);

// ✅ Correct — error response
return $this->respond('back', 'Something went wrong', [], 422);

// ❌ Wrong — breaks API, no JSON fallback
return redirect()->route('admin.blog.index')->with('success', 'Blog created');
return back()->with('success', 'Done');
return redirect()->back();
```

### `$this->respondWithErrors(array $errors)` — For validation errors outside FormRequest

```php
// ✅ Correct
return $this->respondWithErrors(['field' => ['Error message']]);

// ❌ Wrong
return redirect()->back()->withErrors(['field' => 'Error message']);
```

### Return type hints — MANDATORY for action methods

Any controller method that returns `$this->respond()` or `$this->respondWithErrors()` **must** declare `RedirectResponse|JsonResponse` as its return type. The same controller serves both web (redirect) and API (JSON); typing only `RedirectResponse` causes a **500 TypeError** on API requests.

```php
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

// ✅ Correct — works for web redirects and API JSON
public function store(FeatureRequest $request): RedirectResponse|JsonResponse
{
    // ...
    return $this->respond('admin.feature.index', 'Created successfully');
}

public function update(FeatureRequest $request, Model $model): RedirectResponse|JsonResponse
{
    // ...
    return $this->respond('admin.feature.show', 'Updated successfully', ['id' => $model->id]);
}

public function destroy(Model $model): RedirectResponse|JsonResponse
{
    $model->delete();

    return $this->respond('admin.feature.index', 'Deleted successfully');
}

// ❌ Wrong — API returns JsonResponse; PHP throws TypeError → 500
public function store(FeatureRequest $request): RedirectResponse
{
    return $this->respond('admin.feature.index', 'Created successfully');
}
```

**Rules:**

1. **Always** add `RedirectResponse|JsonResponse` when the method body contains `return $this->respond(...)` or `return $this->respondWithErrors(...)`
2. **Always** import both `Illuminate\Http\JsonResponse` and `Illuminate\Http\RedirectResponse`
3. **Never** use `: RedirectResponse` alone on methods that call `$this->respond()` — even if the route is web-only today (it may get an `_api.php` route later)
4. Methods that only call `$this->render()` do not need this union — `render()` has its own return shape
5. If a method returns other types in addition to respond (rare), include them in the union — e.g. `RedirectResponse|JsonResponse|View`

Enforced by `tests/Api/Shared/ApiRespondReturnTypeTest.php`.

### Method Signature

```php
$this->respond(
    string $route,       // Named route OR 'back'
    string $message,     // Flash message / JSON message
    array $data = [],    // Extra data (returned in JSON mode)
    int $status = 200,   // HTTP status code
    string $flashKey = '', // Auto-determined from status if empty
    array|string|int|null $routeParams = null  // Route parameters
)
```

## Formatted Dates in Responses

When shaping data for `$this->render()`:

- **Date only** → `'created_date' => $model->created_date`
- **Date + time** → `'created_date_time' => $model->created_date_time`
- **Never** return raw `created_at` or `->format(...)` for app models
- **Filter** on `created_at` (`whereDate`, `whereBetween`) is still fine — but **never sort** on it. Sort on `id` (`->latest('id')`), see `sorting-conventions`
- Exceptions: Larapay, Laraship, Laravel notifications
