# Version Switcher Conventions

## Overview

The version switcher system allows swapping between multiple design variants of UI sections and theme components at build/runtime without code changes — only a config value update in `config/versionSwitcher.php`.

Both **Blade** (runtime resolution) and **TSX** (build-time resolution) must be kept in sync.

## Mandatory — Always Build New UI With the Version Approach

Every new user-facing page, page section, or theme component MUST be created using the version-switcher approach from the start — even when only one design is needed today. Never build a flat, single-file page/section that would have to be restructured later to add a variant.

This means, for anything new:

1. Create it as a versioned unit with a `v1` file (`v1.tsx` + `v1.blade.php`), never as a single inline/flat file. Theme components use `version1` naming instead of `v1` (see naming table).
2. Add its key to the correct group in `config/versionSwitcher.php` with value `'v1'` (or `'version1'` for theme components).
3. Register its directory in `scripts/generate-version-switcher.js` (`GROUP_PATHS` `_baseDir` or `_custom`) if it is a new group/non-standard path.
4. Add the runtime Blade switcher (`index.blade.php` / `active.blade.php` reading `config(...)`), and let the generator produce the TSX `index.tsx` switcher — never hand-write the generated `index.tsx`.
5. Keep Blade and TSX in sync (dual-render rule).

Only `v1` is required at creation time. Do NOT pre-create empty `v2`/`v3` files — the point is that the structure already supports adding `v2` later by dropping in `v2.tsx` + `v2.blade.php` and flipping the config value, with zero refactor.

When editing an existing flat page/section that predates this rule and you are adding a variant, convert it to the version approach first (extract current design into `v1`), then add the new version — the same way the pricing `layout` section was converted.

**Never** put page/section body markup directly in a compositor, `_switcher.blade.php`, or page file when it represents a design that could have variants. That body belongs in a `v1` file behind the switcher.

## Config File — `config/versionSwitcher.php`

All version selections live here, organized into groups:

```php
return [
    'theme' => [
        'header' => 'sticky',          // regular | sticky
        'top_header' => 'version1',    // version1 | version2 | version3 | version4
        'footer' => 'version2',        // version1 | version2 | version3 | version4
        'mobile_menu' => 'version1',   // version1 | version2
    ],
    'pages' => [
        'about' => 'v1',               // v1 | v2 | v3
        'blog' => 'v1',                // v1 | v2 | ...
        'blog_detail' => 'v1',
        'service' => 'v1',
        'service_detail' => 'v1',
    ],
    'home' => [
        'hero' => 'v1',                // v1 | v2 | v3
        'about' => 'v1',
        'stats' => 'v1',
        'features' => 'v1',
        'services' => 'v1',
        'clients' => 'v1',
        'projects' => 'v1',
        'team' => 'v1',
        'testimonials' => 'v1',
        'newsletter' => 'v1',
        'appointment' => 'v1',
        'contact' => 'v1',
        'why_us' => 'v1',
    ],
];
```

### Naming Conventions

| Group | Version naming | Example |
|-------|---------------|---------|
| `theme` | `version1`, `version2`, ... | `'top_header' => 'version1'` |
| `pages` | `v1`, `v2`, ... | `'about' => 'v1'` |
| `home` | `v1`, `v2`, ... | `'hero' => 'v1'` |

Theme components use `versionN` (full word). Page/section components use `vN` (short). Never mix.

---

## File Structure

### Theme Components (layout-level)

Theme versions live in the themes directory:

```
resources/views/themes/guest_default/app/{component}/
├── active.blade.php           ← Blade switcher file
├── version1.blade.php         ← Version 1
├── version2.blade.php         ← Version 2
├── version3.blade.php         ← Version 3
└── version4.blade.php         ← Version 4

resources/js/themes/guest_default/app/{component}/
├── index.tsx                  ← TSX switcher (auto-generated)
├── version1.tsx               ← Version 1
├── version2.tsx               ← Version 2
├── version3.tsx               ← Version 3
└── version4.tsx               ← Version 4
```

**Existing theme components:**

| Component | Blade path | TSX path |
|-----------|-----------|----------|
| `top_header` | `themes/guest_default/app/top-header/` | `themes/guest_default/app/top-header/` |
| `footer` | `themes/guest_default/app/footer/` | `themes/guest_default/app/footer/` |
| `appointment` | `themes/guest_default/app/appointment/` | `themes/guest_default/app/appointment/` |
| `dpdp_consent` | `themes/guest_default/app/dpdp-consent/` | `themes/guest_default/app/dpdp-consent/` |
| `mobile_menu` | `themes/guest_default/app/header/mobile-menu/` | `themes/guest_default/app/header/mobile-menu/` |

Note: `header` key uses `regular`/`sticky` subfolder resolution, not version files.

### Home Page Sections

Home section versions live alongside the page:

```
resources/views/features/webpages/user/home/{section}/
├── index.blade.php            ← Blade switcher file
├── v1.blade.php               ← Version 1
├── v2.blade.php               ← Version 2
└── v3.blade.php               ← Version 3

resources/js/pages/webpages/user/home/{section}/
├── index.tsx                  ← TSX switcher (auto-generated)
├── v1.tsx                     ← Version 1
├── v2.tsx                     ← Version 2
└── v3.tsx                     ← Version 3
```

### Full Page Versions (pages group)

Page versions use a `_switcher.blade.php` or inline directory:

```
resources/views/features/{feature}/user/{page}/
├── _switcher.blade.php        ← Blade switcher file (OR use inline in parent)
├── v1.blade.php               ← Version 1
├── v2.blade.php               ← Version 2
└── v3.blade.php               ← Version 3

resources/js/pages/{feature}/user/{page}/
├── index.tsx                  ← TSX switcher (auto-generated)
├── v1.tsx                     ← Version 1
├── v2.tsx                     ← Version 2
└── v3.tsx                     ← Version 3
```

For pages mapped via `GROUP_PATHS._custom` in `scripts/generate-version-switcher.js`:
- `blog` → `resources/js/pages/blog/user/index/`
- `blog_detail` → `resources/js/pages/blog/user/detail/`
- `service` → `resources/js/pages/service/user/index/`
- `service_detail` → `resources/js/pages/service/user/detail/`
- `about` → `resources/js/pages/webpages/user/about/`

---

## How Resolution Works

### Blade — Runtime (`@relativeInclude`)

Blade uses `@relativeInclude` with `config()` to resolve the active version at runtime:

```blade
{{-- Theme component switcher (active.blade.php) --}}
@relativeInclude(config('versionSwitcher.theme.top_header', 'version1'))

{{-- Home section switcher (index.blade.php) --}}
@relativeInclude(config('versionSwitcher.home.hero', 'v1'))

{{-- Page switcher (_switcher.blade.php) --}}
@relativeInclude(config('versionSwitcher.pages.blog', 'v1'))
```

The second argument is the **default fallback** if the config key is missing.

### TSX — Build-time (`scripts/generate-version-switcher.js`)

The prebuild script reads `config/versionSwitcher.php` and generates `index.tsx` files. Each generated file contains only the re-export line — no header/marker comments:

```tsx
export { default } from './v1';
```

For a disabled (empty) section the script generates a null default instead:

```tsx
export default function() { return null; }
```

The script runs automatically as part of `npm run dev` and `npm run build`. After changing the config, restart the dev server or re-build. Never add `// AUTO-GENERATED …` or `// group.key …` header comments to these files — the generator does not emit them.

---

## How to Add a New Versioned Component

### Step 1: Create the version files

**Blade:**
```
resources/views/{path}/{component}/v1.blade.php
resources/views/{path}/{component}/v2.blade.php
```

**TSX:**
```
resources/js/{path}/{component}/v1.tsx
resources/js/{path}/{component}/v2.tsx
```

### Step 2: Create the switcher file

**Blade — for theme components:**
```blade
{{-- active.blade.php --}}
@relativeInclude(config('versionSwitcher.{group}.{key}', 'version1'))
```

**Blade — for home sections:**
```blade
{{-- index.blade.php --}}
@relativeInclude(config('versionSwitcher.home.{section}', 'v1'))
```

**Blade — for pages:**
```blade
{{-- _switcher.blade.php --}}
@relativeInclude(config('versionSwitcher.pages.{page}', 'v1'))
```

**TSX:** The `index.tsx` is auto-generated — do NOT edit it manually.

### Step 3: Add the config key

Add the entry to `config/versionSwitcher.php` in the appropriate group:

```php
'home' => [
    // ... existing keys
    'new_section' => 'v1',
],
```

### Step 4: Register in GROUP_PATHS (TSX only — if non-standard path)

If the component lives in a non-standard directory, add it to `scripts/generate-version-switcher.js`:

```js
const GROUP_PATHS = {
    home: {
        _baseDir: 'resources/js/pages/webpages/user/home',
        // Standard: key maps to _baseDir/key/ — nothing extra needed
    },
    pages: {
        _baseDir: 'resources/js/pages/webpages/user',
        _custom: {
            // Non-standard paths:
            blog: 'resources/js/pages/blog/user/index',
            new_page: 'resources/js/pages/{feature}/user/{page}',
        },
    },
};
```

### Step 5: Include in parent page/layout

**Blade:**
```blade
{{-- In the home index.blade.php --}}
@relativeInclude('new_section.index')

{{-- Or for theme components, in the layout --}}
@relativeInclude('new-component.active')
```

**TSX:**
```tsx
// In the home page component
import NewSection from './new_section';
// ...
<NewSection />
```

### Step 6: Run build

```bash
npm run build   # or restart npm run dev
```

---

## Rules

1. **Always** create BOTH Blade and TSX version files — they must stay in sync
2. **Always** add the config key to `config/versionSwitcher.php` when adding a new versioned component
3. **Never** edit auto-generated `index.tsx` files manually — the prebuild script overwrites them
4. **Always** provide a fallback default in Blade switcher files: `config('versionSwitcher.x.y', 'v1')`
5. **Always** use `versionN` naming for theme components and `vN` naming for pages/sections
6. **Always** add a comment at the top of each version file describing what variant it is
7. **Always** register non-standard TSX paths in `GROUP_PATHS._custom` in `scripts/generate-version-switcher.js`
8. **Never** use `@relativeInclude` with a hardcoded version — always read from config
9. The `header` key in `theme` group is special — it uses `regular`/`sticky` folder resolution in layouts, not version files
10. After changing a config value, clear views (`php artisan view:clear`) for Blade and restart/rebuild for TSX
11. **Always** ensure the top-header container has `relative z-50` (or higher than the main header's z-index) so dropdowns within it (like the appearance toggle) appear above the sticky header

## Z-Index Stacking for Theme Components

When theme components (top-header, header, etc.) are stacked vertically, ensure proper z-index ordering so interactive elements (dropdowns, menus) in upper components appear above lower components:

| Component | Z-Index | Rationale |
|-----------|---------|-----------|
| Top header container | `z-50` (or `z-[60]` in banner layout) | Must be above the main header so dropdowns appear on top |
| Main header (sticky) | `z-40` (default) or `z-50` (banner) | Sits below top-header stacking context |
| Dropdown menus inside top-header | `z-[100]` | Relative to parent stacking context |
