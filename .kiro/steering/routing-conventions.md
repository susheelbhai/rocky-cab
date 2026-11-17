# Routing Conventions

## Directory Structure

Route files are organized by **feature first**, with one file per role:

```
routes/{feature}/{role}.php
```

## Route Files

| Feature | Files |
|---------|-------|
| auth | admin.php, user.php, partner.php |
| blog | admin.php, user.php |
| webpages | admin.php, user.php |
| product | admin.php, user.php |
| service | admin.php, user.php |
| dashboard | admin.php, user.php, partner.php |
| common | admin.php, partner.php |

## Self-Contained Route Files

Each route file is self-contained with its own middleware group:

```php
Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        // routes here
    });
});
```

## Route Name Prefixes

- Admin routes: `admin.{resource}.{action}`
- User routes: `{resource}.{action}` (no prefix)
- 
- Partner routes: `partner.{resource}.{action}`

## web.php

The `routes/web.php` file requires all feature route files wrapped in `ShareDataMiddleware`:

```php
Route::middleware([ShareDataMiddleware::class])->group(function () {
    require __DIR__.'/auth/admin.php';
    // ... all feature files
});
```

## Rules

- Route names must never change (backward compatibility)
- Each file must apply its own middleware group
- New routes go in the appropriate feature/role file
