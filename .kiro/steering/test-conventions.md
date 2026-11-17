# Test Conventions

## Directory Structure

Feature tests are organized by **feature first**, with **role as a subdirectory**:

```
tests/Feature/{Feature}/{Role}/
```

Package unit tests stay in `tests/Unit/`.

## Placement — Feature Under Test (MANDATORY)

Place a test by **what feature is being tested**, matching where that code lives:

1. Identify the primary controller, service, or model under assertion.
2. Put the test under that feature’s folder: `tests/Feature/{Feature}/…` matching `src/Http/Controllers/{Feature}/…` or `src/Services/{Feature}/…`.
3. If a PageRender case hits Warranty routes, it belongs under Warranty — not under B2B with a skip.
4. If a test asserts Stock serial/warehouse behavior (even via a B2B HTTP entry), it belongs under Stock.

Examples:

- `App\Http\Controllers\Auth\Admin\AuthenticatedSessionController` → `tests/Feature/Auth/Admin/AuthenticationTest.php`
- `App\Http\Controllers\Dashboard\User\...` → `tests/Feature/Dashboard/User/...`
- `App\Http\Controllers\Common\Admin\UserController` → `tests/Feature/Common/Admin/UserTest.php`
- `App\Http\Controllers\Stock\Dealer\SerialNumberController` → `tests/Feature/Stock/Dealer/…`
- `App\Services\Warranty\ReplacementLifecycleService` → `tests/Feature/Warranty/…`

Feature-wide tests (no role) may sit directly under the feature folder:

```
tests/Feature/Webpages/LegacySliderRemovedTest.php
```

## Shared Tests — Narrow Scope Only

`tests/Feature/Shared/` is **only** for infrastructure / architecture that is not owned by one feature:

- Build and asset checks (`FrontendBuildTest`, `AssetCompilationTest`)
- Middleware, security headers, sitemap, route invariants
- Architecture isolation (`CrossFeatureIsolationTest`, provider binding isolation)

**Never** invent dump folders such as `Shared/B2BStock/`, `Shared/B2BFinance/`, `Shared/CrossFeature/…` for “needs another feature.” Those tests belong under the feature whose code they exercise.

## Feature Test Layout

| Feature | Roles | Examples |
|---------|-------|----------|
| Auth | Admin, User, Partner | `AuthenticationTest.php`, `SocialAuthTest.php` |
| Blog | Admin | `BlogTest.php` |
| Webpages | Admin, User | `FaqTest.php`, `PublicTest.php` |
| Product | Admin | `ProductTest.php`, `ProductCategoryTest.php` |
| Service | Admin | `ServiceTest.php` |
| Dashboard | Admin, User, Partner | `ProtectedTest.php`, `Settings/ProfileUpdateTest.php` |
| Common | Admin | `UserTest.php`, `FormsTest.php`, `RoleTest.php` |
| Shared | Infra only | `CrossFeatureIsolationTest.php`, `FrontendBuildTest.php` |

## Rules

- Every feature test belongs under its feature folder — not under `Admin/`, `User/`, etc. at the root
- Match the controller/service namespace of the code under test
- Settings and profile tests belong to **Dashboard**, not Auth
- Admin CRUD for users, roles, partners belongs to **Common**
- New tests follow Pest conventions (`test()` or `it()`)
- Tests are published per feature via `*Publish` classes (same as migrations and routes) — do **not** publish Feature A’s tests via Feature B’s publish path as a workaround
- **Never** use `markTestSkipped` / `->skip()` / `class_exists` because another feature is unpublished — see cross-feature isolation (fix code or move the test)

## Publish Pipeline Must Never Ship an Unpublished Feature's Tests (MANDATORY)

Any publish-pipeline code that copies test paths (`tests/Api/{Feature}`, `tests/Feature/{Feature}`, `tests/Browser/{Feature}`) MUST iterate **only the set of features actually being published** — the features passed to the publish run merged with the `.ecom-published-features.json` manifest. It MUST NOT iterate the whole `FeatureRegistry`.

Shipping `tests/{Api,Feature,Browser}/{Feature}` for a feature that is absent from the manifest and whose models/controllers/routes were never published is a **hard isolation violation**: the published test references classes (`App\Models\{Feature}\...`) that do not exist in the host, producing `Class ... not found` at every run.

```php
// ❌ Wrong — copies EVERY registered feature's tests, published or not
foreach (FeatureRegistry::features() as $feature) {
    PublishService::copyPaths($feature->apiTestPaths());
}

// ✅ Correct — gate on the published set (manifest + this run)
$publishedNames = PublishService::mergePublishedFeatures($features);
foreach (FeatureRegistry::features() as $feature) {
    if (! in_array($feature->name(), $publishedNames, true)) {
        continue;
    }
    PublishService::copyPaths($feature->apiTestPaths());
}
```

This is the pipeline counterpart of "do not publish Feature A's tests via Feature B's publish path": the rule now also binds the *publisher*, not just hand-authored test placement.

## Dusk Smoke Tests — MANDATORY

Every feature MUST have Dusk browser smoke tests that verify every page renders without JavaScript console errors. This applies to:
- New features (create a new `tests/Browser/{Feature}/{Role}SmokeTest.php`)
- New pages added to existing features (append tests to the existing `{Role}SmokeTest.php`)

### Directory Structure

```
tests/Browser/{Feature}/{Role}SmokeTest.php
```

### Test Pattern

Use the `visitAndAssertNoJsErrors()` helper — NEVER use `pause(3000)`:

```php
<?php

use App\Models\Auth\Admin;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin {feature} index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/{feature}');
    });
});

test('admin {feature} create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/{feature}/create');
    });
});
```

### Rules

1. **Every page** that a feature exposes MUST have a Dusk smoke test (index, create, show, edit)
2. **When adding new pages to an existing feature**, add corresponding tests to the existing `{Role}SmokeTest.php` file
3. **Always** use `visitAndAssertNoJsErrors($browser, $url)` — never `->visit()->pause(3000); assertNoJsErrors()`
4. **Always** reuse existing users: `Model::first() ?? Model::factory()->create()`
5. **Always** use `beforeEach` to set up the authenticated user once per test class
6. **Do not** skip Dusk cases because another feature is unpublished — put those page tests under the feature that owns the routes, or make this feature’s UI tolerate absence via feature flags
7. **One test file per role** per feature: `AdminSmokeTest.php`, `UserSmokeTest.php`, etc.
8. **Cross-feature pages** MUST pass feature flags as props and conditionally render — never call `route()` for routes that might not exist
9. **Subfeature-gated pages MUST guard their smoke-test visit with the same config flag that gates the route.** When a route is only registered if `config('subfeatures_*....')` is true (e.g. a route inside `if (config('subfeatures_ecommerce.admin_order_creation.admin', ...))`), the Dusk smoke test for that page MUST `markTestSkipped()` when the flag is off — otherwise the suite fails on every default install where the subfeature is disabled (the page 404s). Read the route's gating config and mirror it exactly. This is a permitted **config-gap** skip (like "2FA disabled in config"), and is distinct from the forbidden "another feature is unpublished" skip in rule 6.
