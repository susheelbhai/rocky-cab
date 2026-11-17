# New Feature Checklist

> Package steps (Publish class, FeatureRegistry, publish commands) apply only in package development mode. When the mode is off, skip them entirely. See agent-behavior.

## Before You Start

1. **Read an existing feature** — in package development mode (the folder `susheelbhai/laravel-basekit/` exists) run `find {package_path} -type f | grep -i {similar_feature}`; otherwise search the project. Read its Publish class, controllers, models, routes, pages, menus, tests
2. **Determine which package (package development mode only)** — basekit features go in `susheelbhai/laravel-basekit/`, ecom features go in `susheelbhai/laravel-ecom/`
3. **Determine roles** — which roles need access (admin, user, partner, dealer, distributor, technician)

## Artifacts Checklist

Every new feature needs ALL of the following. Missing any = broken publish.

### 1. Publish Class

```
src/Publishes/Features/{Feature}Publish.php
```

Must implement: `name()`, `description()`, `paths()`, `routeRequires()`, `menuImports()`, `seederCalls()`, `apiRouteRequires()`, `apiTestPaths()`

In package development mode, register it in the package's `FeatureRegistry::features()` array.

### 2. Config Key

Add to `config/features.php`:
```php
'{feature}' => env('FEATURE_{FEATURE}', false),
```

### 3. Models

```
src/Models/{Feature}/{ModelName}.php
```

- Namespace: `App\Models\{Feature}`
- Extend `App\Models\Model` (standard), `BaseMediaModel` / `BaseInternalMediaModel` / `BaseExternalMediaModel` (with media), or `BaseAuthenticatable` (auth users) — see `model-conventions.mdc`
- **Do not** extend `Illuminate\Database\Eloquent\Model` or add `HasFormattedDates` manually
- Use `HasFactory` trait
- Define `$fillable`, `$casts`, relationships
- Define `registerMediaCollections()` if using media
- Define computed attributes (`display_img`, `*_converted`, etc.)

### 4. Controllers

```
src/Http/Controllers/{Feature}/{Role}/{Feature}Controller.php
```

- Namespace: `App\Http\Controllers\{Feature}\{Role}`
- Extend `Controller`
- Use `$this->render()` for pages, `$this->respond()` for actions
- Action methods (`store`, `update`, `destroy`, approve/reject, etc.) that call `$this->respond()` **must** return `RedirectResponse|JsonResponse` and import both classes
- Use `$this->seo(title: '...')` before rendering
- Standard CRUD methods: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`

#### Controller Patterns

```php
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

// Index — paginate with ->through() to shape response
public function index()
{
    $data = Model::latest('id')->paginate(15)->through(fn ($item) => [
        'id' => $item->id,
        'title' => $item->title,
        'is_active' => $item->is_active,
        'display_img' => $item->display_img,
        'created_date' => $item->created_date,
    ]);
    $this->seo(title: 'Feature — Role');
    return $this->render('feature/role/index', compact('data'));
}

// Show — findOrFail and pass single resource
public function show($id)
{
    $data = Model::findOrFail($id);
    $this->seo(title: "{$data->title} — Role");
    return $this->render('feature/role/show', compact('data'));
}

// Store — create, then respond with redirect
public function store(FeatureRequest $request): RedirectResponse|JsonResponse
{
    $data = new Model;
    $data->fill($request->validated());
    $data->save();
    return $this->respond('admin.feature.index', 'Created successfully');
}

// Update — find, update, respond
public function update(FeatureRequest $request, $id): RedirectResponse|JsonResponse
{
    $data = Model::findOrFail($id);
    $data->fill($request->validated());
    $data->save();
    return $this->respond('admin.feature.index', 'Updated successfully');
}

// Destroy — delete and respond
public function destroy($id): RedirectResponse|JsonResponse
{
    Model::findOrFail($id)->delete();
    return $this->respond('admin.feature.index', 'Deleted successfully');
}
```

### 5. Form Requests

```
src/Http/Requests/{Feature}/{Feature}Request.php
```

- Namespace: `App\Http\Requests\{Feature}`
- Standard `rules()` and `authorize()` methods

### 6. Routes (Web)

```
routes/{feature}/{role}.php
```

Self-contained with middleware group:

```php
Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::prefix('{feature}')->name('{feature}.')->group(function () {
            Route::get('/', [Controller::class, 'index'])->name('index');
            Route::get('/create', [Controller::class, 'create'])->name('create');
            Route::post('/', [Controller::class, 'store'])->name('store');
            Route::get('/{id}', [Controller::class, 'show'])->name('show');
            Route::get('/{id}/edit', [Controller::class, 'edit'])->name('edit');
            Route::put('/{id}', [Controller::class, 'update'])->name('update');
            Route::delete('/{id}', [Controller::class, 'destroy'])->name('destroy');
        });
    });
});
```

### 7. Routes (API)

```
routes/{feature}/{role}_api.php
```

See `api-conventions.md` for structure.

### 8. Pages (Inertia/React)

```
resources/js/pages/{feature}/{role}/index.tsx
resources/js/pages/{feature}/{role}/create.tsx
resources/js/pages/{feature}/{role}/edit.tsx
resources/js/pages/{feature}/{role}/show.tsx
```

Follow `index-page-conventions.md`, `form-conventions.md`, and `component-conventions.md`.

### 9. Migrations

```
database/migrations/{Feature}/YYYY_MM_DD_HHMMSS_create_{table}_table.php
```

### 10. Factories

```
database/factories/{Feature}/{Model}Factory.php
```

Namespace: `Database\Factories\{Feature}`

### 11. Seeders (BOTH environments)

```
database/seeders/Testing/{Feature}/{Model}Seeder.php
database/seeders/Production/{Feature}/{Model}Seeder.php
```

Each seeder uses:
```php
include __DIR__.'/../data/data.php';
Model::insert($table_variable);
```

Even if data is empty `[]`, the seeder must exist.

### 12. Menu Files (BOTH JS and PHP)

```
resources/data/js/menu/{feature}/{role}.ts
resources/data/php/menu/{feature}/{role}.php
```

TS files must export `const main = [...]` (admin/sidebar) or `const header = [...]` (public guest header). See `menu-conventions.md`.

**Public-facing feature?** Creating the menu file is not enough — add the feature name to `MenuGenerator::USER_GUEST_MENU_FEATURES` (and `PhpMenuGenerator::USER_HEADER_MENU_FEATURE_ORDER` for ordering) in the package source, or the guest-header link is silently dropped. See the "Public-header features must be allowlisted" section in `menu-conventions.md`.

### 13. Feature Tests

```
tests/Feature/{Feature}/{Role}/{Feature}Test.php
```

### 14. Browser Smoke Tests

```
tests/Browser/{Feature}/{Role}SmokeTest.php
```

See `test-conventions.md` for pattern using `visitAndAssertNoJsErrors()`.

### 15. API Smoke Tests

```
tests/Api/{Feature}/{Role}SmokeTest.php
```

See `api-conventions.md` for pattern.

### 16. Events, Listeners, Notifications (if applicable)

```
src/Events/{Feature}/
src/Listeners/{Feature}/
src/Notifications/{Feature}/
```

See `notification-conventions.md` for the Event → Listener → Notification pattern.

### 17. Views (Blade — even if just .gitkeep)

```
resources/views/features/{feature}/
```

---

## Services — When and How

Create a service when:
- Business logic is complex (more than basic CRUD)
- Logic is shared across multiple controllers
- Logic involves multiple models or external APIs

**Directory:** `src/Services/{Feature}/{ServiceName}.php`

**Namespace:** `App\Services\{Feature}`

```php
<?php

namespace App\Services\Feature;

class FeatureService
{
    public function __construct(
        private SomeDependency $dependency
    ) {}

    public function doSomething(Model $model, array $data): Result
    {
        // Business logic here
    }
}
```

Inject services into controllers via constructor or method injection.

---

## Cross-Feature Relationships on Models

When a model needs a relationship to an optional feature's model, use the guard pattern:

```php
public function warrantyCards(): HasMany
{
    $relation = $this->hasMany(\App\Models\Warranty\WarrantyCard::class);

    if (! config('features.warranty', false)) {
        $relation->whereRaw('1 = 0');
    }

    return $relation;
}
```

This ensures the relationship method exists but returns empty results when the feature isn't published.

---

## Publish Class paths() — Complete Template

```php
public function paths(): array
{
    return [
        // Controllers
        $this->src('/Http/Controllers/{Feature}/Admin') => app_path('Http/Controllers/{Feature}/Admin'),
        // Models
        $this->src('/Models/{Feature}') => app_path('Models/{Feature}'),
        // Routes
        $this->base('/routes/{feature}') => base_path('routes/{feature}'),
        // Pages
        $this->base('/resources/js/pages/{feature}') => base_path('resources/js/pages/{feature}'),
        // Views
        $this->base('/resources/views/features/{feature}') => base_path('resources/views/features/{feature}'),
        // Database
        $this->base('/database/migrations/{Feature}') => database_path('migrations/{Feature}'),
        $this->base('/database/factories/{Feature}') => database_path('factories/{Feature}'),
        $this->base('/database/seeders/Testing/{Feature}') => database_path('seeders/Testing/{Feature}'),
        $this->base('/database/seeders/Production/{Feature}') => database_path('seeders/Production/{Feature}'),
        // Requests
        $this->src('/Http/Requests/{Feature}') => app_path('Http/Requests/{Feature}'),
        // Events, Listeners, Notifications
        $this->src('/Events/{Feature}') => app_path('Events/{Feature}'),
        $this->src('/Listeners/{Feature}') => app_path('Listeners/{Feature}'),
        $this->src('/Notifications/{Feature}') => app_path('Notifications/{Feature}'),
        // Services
        $this->src('/Services/{Feature}') => app_path('Services/{Feature}'),
        // Tests
        $this->base('/tests/Feature/{Feature}') => base_path('tests/Feature/{Feature}'),
        $this->base('/tests/Browser/{Feature}') => base_path('tests/Browser/{Feature}'),
        // Menu
        $this->base('/resources/data/js/menu/{feature}') => base_path('resources/data/js/menu/{feature}'),
        $this->base('/resources/data/php/menu/{feature}') => base_path('resources/data/php/menu/{feature}'),
    ];
}
```

---

## Final Steps After Creating All Files

1. In package development mode, register the Publish class in the package's `FeatureRegistry`
2. Add config key to `config/features.php`
3. Add seeder calls to the Publish class's `seederCalls()`
4. Add route requires to `routeRequires()` and `apiRouteRequires()`
5. Set `menuImports()` to the feature name
6. Set `apiTestPaths()` to the test directory
7. In package development mode, ask the user to publish (never run it yourself) and test: `php artisan {package}:publish-feature {feature}`
