# Cross-Feature Isolation

## Rule

Features across all packages (`susheelbhai/laravel-basekit` and `susheelbhai/laravel-ecom`) are **independently publishable**. A project may publish any subset of features from either package. Code in one feature MUST NOT directly import or reference classes from another feature — doing so will cause fatal errors in projects that haven't published the dependency.

This applies to both packages:
- `susheelbhai/laravel-basekit` — base features (Auth, Blog, Webpages, Product, Service, Dashboard, Common)
- `susheelbhai/laravel-ecom` — ecom features (Ecommerce, B2B, Stock, Warranty, Wallet, Finance, Purchase, Laraship)

## Features List

### Basekit Features

| Feature | Config Key |
|---------|------------|
| Auth | Always available (core) |
| Blog | `features.blog` |
| Webpages | `features.webpages` |
| Product | `features.product` |
| Service | `features.service` |
| Dashboard | Always available (core) |
| Common | Always available (core) |

### Ecom Features

| Feature | Config Key |
|---------|------------|
| Ecommerce | `features.ecommerce` |
| B2B | `features.b2b` |
| Stock | `features.stock` |
| Warranty | `features.warranty` |
| Wallet | `features.wallet` |
| Finance | `features.finance` |
| Purchase | `features.purchase` |
| Incentive | `features.incentive` |
| Laraship | `features.laraship` |

## What Is Forbidden

```php
// ❌ Wrong — importing a class from another feature at the top of the file
use App\Models\Warranty\WarrantyCard;
use App\Services\B2B\SomeService;
use App\Http\Controllers\Wallet\Admin\WalletController;

class StockFeatureController extends Controller
{
    public function show()
    {
        $card = WarrantyCard::find(1); // Fatal if warranty feature not published
    }
}
```

```tsx
// ❌ Wrong — importing a component from another feature's pages
import WarrantyBadge from '@/pages/warranty/admin/components/WarrantyBadge';
```

## What Is Allowed

### PHP — Use `config()` guard + `app()` resolution

```php
// ✅ Correct — guard with config, resolve class inside the guard
if (config('features.warranty', false)) {
    $warrantyCard = app(\App\Models\Warranty\WarrantyCard::class)
        ::where('serial_number_id', $serialNumber->id)
        ->first();
}
```

### PHP — Use `route()` helper for cross-feature redirects

```php
// ✅ Correct — route names are strings, no class import needed
if (config('features.b2b', false)) {
    return redirect()->route('dealer.qr-retail-sale.create', [
        'product_id' => $serialNumber->product_id,
        'serial_number' => $serialNumber->serial_number,
    ]);
}
```

### PHP — Pass feature flags as Inertia props

```php
// ✅ Correct — controller passes feature flags to frontend
return $this->render('stock/admin/serial-numbers/show', [
    'serialNumber' => $serialNumber,
    'features' => [
        'b2b' => config('features.b2b', false),
        'warranty' => config('features.warranty', false),
    ],
]);
```

### Frontend — Conditionally render based on feature props

```tsx
// ✅ Correct — conditionally show UI elements based on feature flags
{features.warranty && (
    <button className="cursor-pointer rounded-button bg-primary px-4 py-2">
        QR for Warranty Claim
    </button>
)}
```

### Frontend — Shared components stay in `resources/js/components/`

```tsx
// ✅ Correct — shared component that works with any feature combination
// resources/js/components/stock/QrCodeGenerator.tsx
interface Props {
    features: { b2b: boolean; warranty: boolean };
}
```

## Rules Summary

1. **NEVER** use `use` to import a class from another feature at the top of a PHP file
2. **ALWAYS** wrap cross-feature logic in `if (config('features.{feature}', false))`
3. **ALWAYS** use `app()` to resolve cross-feature classes inside the config guard
4. **ALWAYS** pass feature flags as props to frontend components — never hardcode feature availability
5. **NEVER** import frontend modules (components, hooks, types) from another feature's `pages/` directory
6. Shared code that multiple features use belongs in `resources/js/components/`, `src/Services/Common/`, `src/Helpers/`, or `src/Contracts/`
7. Route names (strings) are safe to use cross-feature — they don't create class dependencies
8. Config keys (`config('features.{feature}')`) are always safe — they're just string lookups
9. This rule applies to BOTH `susheelbhai/laravel-basekit` and `susheelbhai/laravel-ecom` packages

## Single Owning Folder for Cross-Feature Files (MANDATORY)

A single file cannot live in two feature folders at once. When one file is relevant to **two (or more) features** — e.g. a controller, service, model, or test that touches both B2B and Warranty — keep it in **exactly one** feature folder: the feature it primarily belongs to (the more relevant / owning feature, usually the one whose entry point or subject-under-test it is). It is then published by that one feature's `*Publish` class only.

The other feature(s) it touches MUST be referenced **conditionally**, never with a top-level `use`, so the app does not break when those other features are not published:

- Guard every cross-feature code path with `if (config('features.{other}', false))`.
- Resolve the other feature's classes inside the guard via `app('App\\...\\OtherClass')` or an inline FQCN string — never a top-level `use` import.
- For method type-hints on cross-feature-only paths, loosen the hint (untyped / `object`) rather than type-hinting the other feature's class.
- For `instanceof`, use an inline FQCN (`$x instanceof \App\Models\B2B\DealerOrder`) — Pint is configured not to hoist these into `use`.

### Choosing the owning folder

Put the file where its primary responsibility / subject lives:

- A controller whose route and main action are B2B, but which also creates a Warranty card → **B2B** folder; call Warranty conditionally.
- A test whose subject-under-test is a B2B model (it creates a `DealerRetailSale`/`DealerReturnRequest` and drives the flow) but which asserts a warranty side effect → **B2B** test folder (the entry point owns it).
- A service that is fundamentally a Warranty service but reads a B2B sale → **Warranty** folder; resolve the B2B model conditionally.

```php
// File lives in ONE folder (B2B). Warranty referenced conditionally.
// app/Http/Controllers/B2B/Dealer/RetailSaleController.php
public function store(Request $request): RedirectResponse|JsonResponse
{
    $sale = DealerRetailSale::create([...]); // own-feature class: direct use is fine

    if (config('features.warranty', false)) {
        app('App\\Services\\Warranty\\WarrantyCardService')->generateForSale($sale);
    }

    return $this->respond('dealer.retail-sales.index', 'Sale recorded');
}
```

This is the placement corollary of the isolation rule: **one folder per file, other features imported conditionally.** Never duplicate the same file into two feature folders to "satisfy" both.

## Tests, Factories, and Suite Failures (MANDATORY)

Features must work in any published subset (B2B alone, Warranty alone, Stock alone, etc.).

1. **Never** hide a missing feature with `markTestSkipped`, `->skip()`, or `class_exists` in feature tests. Prefer `config('features.{feature}', false)` in **application / factory / migration** code.
2. If a published feature’s tests fail because another feature is unpublished, that is an **isolation violation** — fix the runtime code (or factories), or **move the test** under the feature whose controller/service it actually exercises. Do not invent `tests/Feature/Shared/{FeatureA}{FeatureB}/` or `Shared/CrossFeature/…` dump folders.
3. Place tests by **feature under test** (controller/service path). See test conventions.
4. Do not publish Feature A’s tests via Feature B’s `*Publish` paths as a workaround for missing dependencies.
5. Skips are only for true environment/shape gaps unrelated to feature publish (e.g. OTP-only login has no password POST route, 2FA disabled in config, build assets not compiled).
6. **Always-shipped tests must not `use`-import optional-feature classes.** `tests/Feature/Shared/` and `tests/Api/Shared/` ship in every install regardless of which features are published, so a top-level `use App\{Providers,Services,Models,...}\{Stock|B2B|Warranty|Laraship|...}` in them breaks isolation (the class won't exist). Provider/service-binding and any multi-feature tests belong under the owning feature's `tests/Feature/{Feature}/` — one test file per feature — so an unpublished feature simply never ships its test. Never put a multi-feature provider/binding test in `Shared/`. This is scanned by the `CrossFeatureIsolationTest` "Shared tests" case.
7. **🔴 NO TOP-LEVEL `use` IMPORT FROM ANY OTHER FEATURE FOLDER — ब्रह्मा की लकीर.** This is an absolute, uncrossable law. Any file — application code OR test file — that lives in Feature A's folder must NEVER have a top-level `use` import for a class from Feature B's folder. No exceptions. Not for "always-present" features. Not for Stock. Not for Ecommerce. Not for Auth sub-roles. Not for Common. Every feature is independently publishable. A class you assume "will always be there" may not be in a future install subset. The only classes safe to import at the top level are: classes from the **same feature folder** as the file itself, Laravel/PHP framework classes (`Illuminate\...`, `Carbon\...`, `Spatie\...`, etc.), and shared infrastructure that is not feature-owned (`App\Models\Model`, `App\Http\Controllers\Controller`, `App\Traits\...`). Everything else — any `App\Models\{OtherFeature}\...`, `App\Services\{OtherFeature}\...`, `App\Exports\{OtherFeature}\...`, `App\Notifications\{OtherFeature}\...` — must use inline FQCN (`\App\Models\Stock\SerialNumber`) in the method/test body, never a top-level `use`. **There is no "it's probably published" exception. There is no "it's a core feature" exception. There is no test-file exception. One line of `use App\Models\Stock\SerialNumber` at the top of a B2B file is a hard violation, full stop.**

## Laravel Pint (MANDATORY)

Agents **must** run Pint after PHP edits:

```bash
vendor/bin/pint --dirty --format agent
```

The project `pint.json` disables `fully_qualified_strict_types` so Pint does **not** hoist inline FQCNs (e.g. `\App\Models\Stock\SerialNumber`) into top-level `use` imports — that fixer would undo isolation and fail `CrossFeatureIsolationTest`.

When fixing cross-feature code, prefer inline FQCN or `app('App\\…')` strings over top-level `use` for optional-feature classes. Do **not** re-enable `fully_qualified_strict_types` without explicit approval.

If Pint is run with `--no-config` or an override that re-enables import extraction, revert any cross-feature `use` lines it adds back to FQCN / `app('…')`.

## Verification (MANDATORY)

In package development mode (the folder `susheelbhai/laravel-basekit/` exists), after making **any** change to files in `susheelbhai/laravel-ecom/` (and after Pint on those files), you MUST run:

```bash
php artisan test --filter=CrossFeatureIsolationTest
```

This test validates that no new cross-feature imports were introduced across PHP, TSX/TS, Blade, and route files. If it fails, fix the violation before proceeding — do NOT add the import to the allowed list without explicit user approval.

Passing `CrossFeatureIsolationTest` alone is not enough: a green isolation scan with skipped or relocated-to-Shared tests that still hard-require unpublished features is still a violation.
