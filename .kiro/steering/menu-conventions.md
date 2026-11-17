---
inclusion: always
---

# Menu & Navigation Conventions

## Rule

**Every new feature that adds routes MUST also add corresponding menu items to the relevant navigation menu.** No exceptions. A feature is not complete until its pages are accessible from the navigation.

## Menu Data Files

Each role has two menu data files that must be kept in sync:

| Role | TypeScript (React/Inertia) | PHP (Blade/SSR) |
|------|---------------------------|-----------------|
| Admin | `resources/data/js/admin.ts` | `resources/data/php/admin.php` |
| User | `resources/data/js/user.ts` | `resources/data/php/user.php` |
| Partner | `resources/data/js/partner.ts` | `resources/data/php/partner.php` |

These are the **top-level role menu templates**. Each one imports per-feature menu items and assembles the final sidebar/header.

`resources/data/js/user.ts` and `resources/data/php/user.php` hold **both** user menus:

| Export | Used by | Item shape |
|--------|---------|------------|
| `guestMenuItems` / `guestProfileItems` | Public pages (`layouts/user/app-layout`, guest header) | `{ name, routeName }` |
| `mainNavItems` / `footerNavItems` / `profileNavItems` | Logged-in user app (`layouts/user/app-sidebar-layout`, `user_default` sidebar) | `{ title, routeName, icon }` |

Public marketing features (webpages, blog, service, product) contribute `main`/`header` to `guestMenuItems`. Dashboard (and other app features) contribute `main`/`profile`/`footer` to the sidebar arrays. Do not dump Home/About into the logged-in sidebar.

Public pages keep the guest header whether the visitor is logged in or not. Authenticated user app pages (dashboard, profile, 2FA) use `@/layouts/user/app-sidebar-layout` / `<x-layout.user.app-sidebar>` and the `user_default` theme — not `admin_default` and not the guest header.

### Per-Feature Menu Files

Each feature provides its own menu items per role:

```
resources/data/js/menu/{feature}/{role}.ts
resources/data/php/menu/{feature}/{role}.php
```

Example: `resources/data/js/menu/blog/admin.ts`, `resources/data/php/menu/blog/admin.php`

## User Header Menu Structure

### TypeScript (`header_user.ts`)

```ts
const menuItems = [
    { name: "Display Name", routeName: "route.name" },
];
```

### PHP (`header_user.php`)

```php
return [
    'menuItems' => [
        ['name' => 'Display Name', 'routeName' => 'route.name'],
    ],
    'profileItems' => [
        ['name' => 'Profile', 'routeName' => 'profile.edit'],
        ['name' => 'Logout', 'routeName' => 'logout', 'method' => 'post'],
    ],
    'loginRoute' => 'login',
];
```

## Admin/Role Sidebar Menu Structure

### TypeScript (`sidebar_admin.ts`)

```ts
const mainNavItems = [
    // Top-level item (no children)
    {
        title: "Dashboard",
        routeName: "admin.dashboard",
        icon: LayoutGrid,
    },
    // Group with children
    {
        title: "Group Name",
        icon: IconComponent,
        children: [
            {
                title: "Child Page",
                routeName: "admin.resource.index",
                icon: ChildIcon,
            },
        ],
    },
];
```

- `title`: The visible label in the sidebar
- `routeName`: The Laravel named route (for leaf items)
- `icon`: A `lucide-react` icon component
- `children`: Optional array of sub-items (creates a collapsible group)

### PHP (`admin_sidebar.php`)

```php
$sidebarMenu = [
    [
        'group' => 'Menu',
        'icon' => 'ri-dashboard-line',
        'items' => [
            ['name' => 'Dashboard', 'icon' => 'fas fa-tv', 'route' => 'admin.dashboard'],
            [
                'name' => 'Group Name',
                'icon' => 'fas fa-box',
                'children' => [
                    ['name' => 'Child Page', 'icon' => 'fas fa-file', 'route' => 'admin.resource.index'],
                ],
            ],
        ],
    ],
];
```

- `name`: The visible label
- `icon`: A Font Awesome icon class
- `route`: The Laravel named route
- `children`: Optional array of sub-items (creates a collapsible group)

## Rules

1. **Always** add a menu item when creating new routes/pages for any role
2. **Always** update BOTH the TypeScript (`.ts`) and PHP (`.php`) menu files — they must stay in sync
3. **Always** place the menu item in the correct role's data file
4. **Always** use the exact Laravel named route in `routeName` (TS) / `route` (PHP)
5. **Always** import and use a `lucide-react` icon for sidebar items in the TS file
6. **Always** use a Font Awesome icon class for sidebar items in the PHP file
7. **Always** group related items under a parent with `children` array
8. For admin/role sidebars, place new items in a logical position (related to existing groups or at the end)
9. For user header menu, add items in the order they should appear in the navigation bar

## Aggregator generators (JS ↔ PHP parity)

Feature menus live in `resources/data/{js|php}/menu/{feature}/{role}.*`. Generators rebuild role aggregators (`admin.ts` / `admin.php`, `user.ts` / `user.php`, …).

**Both JS and PHP aggregators must stay short:** import/include feature modules and merge at load time. Do **not** bake the full merged tree into the aggregator (that produces huge `admin.php` dumps and breaks parity with JS).

| Side | Main nav merge | Footer / profile |
|------|----------------|------------------|
| JS | `mergeSidebarNavItems(...)` from `@/lib/merge-sidebar-nav-items` | array spreads |
| PHP | `\App\Support\MergeSidebarNavItems::merge(...)` | `array_merge` |

Align PHP to JS when they diverge — not the reverse.

## Public-header features must be allowlisted (guest menu)

A per-feature `resources/data/{js,php}/menu/{feature}/user.*` file that exports `header` (or `main`) is **not enough** to make a link appear in the public guest header. The aggregator generators only merge a feature's user menu into `guestMenuItems` when that feature is on a hardcoded allowlist. A feature not on the allowlist is treated as a logged-in **sidebar** feature, and its `header` key is silently dropped (`header` has no sidebar mapping), so **no link appears and no error is raised**.

When adding a new **public-facing** feature (one whose link belongs on the guest header, e.g. a marketing/pricing/catalog page), you MUST add its feature name to the allowlist (in package development mode: in the package source; otherwise in the project's copy):

- `MenuGenerator::USER_GUEST_MENU_FEATURES` in `src/Commands/Helper/MenuGenerator.php` — drives **both** the JS (`user.ts`) and PHP (`user.php`) guest-menu merge.
- `PhpMenuGenerator::USER_HEADER_MENU_FEATURE_ORDER` in `src/Commands/Helper/PhpMenuGenerator.php` — controls the **left-to-right order** of the feature's items in the header (features not listed are appended last).

After editing these constants, re-run `basekit:publish-feature {feature}` (or the menu generation) so the project's `resources/data/js/user.ts` and `resources/data/php/user.php` aggregators are regenerated with the new import + merge.

```php
// ✅ New public feature "pricing" — added to the guest-header allowlist
// src/Commands/Helper/MenuGenerator.php
public const USER_GUEST_MENU_FEATURES = [
    'webpages', 'blog', 'service', 'product', 'pricing',
];

// ❌ Wrong — only creating resources/data/js/menu/pricing/user.ts with `header`.
// The link never renders because 'pricing' isn't allowlisted; the header key is dropped.
```

Rule of thumb: if the new feature's link should sit next to Home/About/Blogs/Services/Product, it is a guest-header feature and must be allowlisted. If it belongs only in the logged-in sidebar, export `main`/`footer`/`profile` (not `header`) and leave it off the guest allowlist.
