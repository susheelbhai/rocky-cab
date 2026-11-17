<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Version Switcher — Centralized UI Version Control
    |--------------------------------------------------------------------------
    |
    | All versioned UI components are controlled from this single file.
    | Change a value here to switch designs. Both TSX (build-time) and
    | Blade (runtime) read from this file.
    |
    | TSX: The prebuild script (scripts/generate-version-switcher.js) parses
    |      this file and generates static re-exports before Vite runs.
    | Blade: Uses config('versionSwitcher.{group}.{key}') at runtime.
    |
    | After changing a value, restart `npm run dev` or run `npm run build`.
    |
    */

    // ─── Theme (layout-level components) ─────────────────────────────────────

    'theme' => [
        'header' => 'regular', // regular, sticky
        'top_header' => '', // version1, version2, version3, version4
        'footer' => 'version2', // version1, version2, version3, version4
        'mobile_menu' => 'version1', // version1, version2
        'appointment' => 'version1', // version1, version2, version3
        'dpdp_consent' => 'version1', // version1 (bottom bar), version2 (center modal), version3 (full-page gate) — empty to hide
        'cta_bar' => 'version1', // version1 (sticky call / WhatsApp / book bar)
        'scroll_to_top' => 'ring', // ring, pie, arrow (empty to hide)
        'google_map' => true, // true, false
    ],

    // ─── Pages (full page designs) ───────────────────────────────────────────

    'pages' => [
        'coming_soon' => 'v1', // v1, v2, v3
        'profile' => 'v1', // v1, v2, v3, v4
        'download_app' => 'v1', // v1, v2, v3
        'fares' => 'v1', // v1
    ],

    // ─── Product index sections ──────────────────────────────────────────────

    'product' => [
        'layout' => 'v1', // v1 (3-col grid), v2 (featured + 3-col grid), v3 (zigzag rows), v4 (4-col grid), v5 (dense 5-col compact)
        'hero' => 'v1', // v1 (banner image), v2 (muted centered), v3 (text left-aligned), v4 (banner image), v5 (minimal border)
        'card' => 'v1', // v1 (grid-card), v2 (grid-card), v3 (row-card), v4 (grid-card), v5 (compact-card)
        'categories' => 'v1', // v1 (pills), v2 (pills), v3 (pills), v4 (grid), v5 (pills) — empty to hide
    ],

    // ─── Product detail sections ─────────────────────────────────────────────

    'product_detail' => [
        'layout' => 'v1', // v1 (gallery left + info right + description below)
        'gallery' => 'v1', // v1 (thumbnail slider)
        'info' => 'v1', // v1 (title + pricing + CTA + features)
        'description' => 'v1', // v1 (sections with prose)
        'enquiry' => 'v1', // v1 (modal popup) — empty to hide
    ],

    // ─── Service index sections ──────────────────────────────────────────────

    'service' => [
        'layout' => 'v6', // v1 (3-col grid), v2 (zigzag rows), v3 (numbered list), v4 (row cards), v5 (expandable), v6 (bento grid)
        'hero' => 'v4', // v1 (banner image), v2 (muted centered), v3 (bold text only), v4 (clinical), v5 (decorative), v6 (primary bg)
        'card' => 'v4', // v1 (magazine-card), v2 (zigzag-row), v3 (numbered-item), v4 (row-card), v5 (expandable-item), v6 (bento-card)
    ],

    // ─── Service detail sections ─────────────────────────────────────────────

    'service_detail' => [
        'layout' => 'v1', // v1 (sidebar right), v2 (full-width), v3 (sidebar left)
        'hero' => 'v1', // v1 (full-width image), v2 (minimal centered), v3 (split)
        'content' => 'v1', // v1 (prose + features), v2 (card-wrapped), v3 (magazine)
        'sidebar' => 'v1', // v1 (related services) — empty to hide
    ],

    // ─── Pricing index sections ──────────────────────────────────────────────

    'pricing' => [
        'hero' => 'v1',   // v1 (centered heading) — empty to hide
        'layout' => 'v1', // v1 (tabs + sidebar + card grid) | v2 (horizontal compare, no sidebar) | v3 (stacked accordion-style cards)
    ],

    // ─── Pricing checkout page (full page design) ────────────────────────────

    'pricing_checkout' => [
        'layout' => 'v1', // v1 (summary left + billing form right)
    ],

    // ─── Blog index sections ────────────────────────────────────────────────

    'blog' => [
        'layout' => 'v4', // v1 (featured + 3-col grid), v2 (single-col list), v3 (masonry), v4 (row cards), v5 (expandable items)
        'hero' => 'v5', // v1 (banner image), v2 (centered), v3 (minimal), v4 (clinical), v5 (decorative)
        'card' => 'v5', // v1 (content-card), v2 (list-card), v3 (masonry-card), v4 (row-card), v5 (expandable-item)
    ],

    // ─── Blog detail sections ─────────────────────────────────────────────────

    'blog_detail' => [
        'layout' => 'v3', // v1 (sidebar right), v2 (full-width centered), v3 (sidebar left)
        'hero' => 'v2', // v1 (full-width image), v2 (minimal centered), v3 (split image+text)
        'content' => 'v3', // v1 (prose + blockquotes), v2 (magazine drop cap), v3 (card-wrapped)
        'sidebar' => 'v3', // v1 (ad + related list), v2 (category + author + posts), v3 (large image cards)
        'comments' => 'v3', // v1 (standard list), v2 (bubble chat), v3 (minimal threaded)
    ],

    // ─── About page sections ─────────────────────────────────────────────────

    'about' => [
        'hero' => 'v1', // v1, v2, v3
        'story' => 'v1', // v1, v2, v3
        'values' => 'v2', // v1, v2, v3
        'founder' => 'v3', // v1, v2, v3
        'cta' => 'v1', // v1, v2, v3
    ],

    // ─── Contact page sections ───────────────────────────────────────────────

    'contact' => [
        'hero' => 'v1', // v1
        'info_form' => 'v1', // v1
        'map' => 'v1', // v1
    ],

    // ─── Home page sections ──────────────────────────────────────────────────

    'home' => [
        'hero' => 'v1', // v1, v2, v3
        'about' => 'v1', // v1, v2, v3
        'stats' => 'v1', // v1, v2, v3
        'features' => '', // v1, v2, v3
        'services' => 'v1', // v1, v2, v3
        'clients' => '', // v1, v2, v3
        'projects' => '', // v1, v2, v3
        'team' => '', // v1, v2, v3
        'testimonials' => 'v1', // v1, v2, v3
        'newsletter' => '', // v1, v2, v3
        'contact' => '', // v1
        'why_us' => '', // v1
        'marquee' => '', // v1
    ],

    // ─── Cab: home page sections ─────────────────────────────────────────────

    'cab_home' => [
        'booking' => 'v2', // v1 (centered card), v2 (card overlapping hero + call/WhatsApp strip)
        'how_it_works' => 'v1', // v1
        'popular_routes' => 'v1', // v1
        'fleet' => 'v1', // v1
        'trust' => 'v1', // v1
        'cta' => 'v1', // v1
    ],

    // ─── Cab: routes index sections ──────────────────────────────────────────

    'cab_routes' => [
        'hero' => 'v1', // v1
        'layout' => 'v1', // v1
        'card' => 'v1', // v1
    ],

    // ─── Cab: route detail sections ──────────────────────────────────────────

    'cab_route_detail' => [
        'layout' => 'v1', // v1
        'fares' => 'v1', // v1
        'booking' => 'v1', // v1
    ],

    // ─── Cab: fleet index sections ───────────────────────────────────────────

    'cab_fleet' => [
        'hero' => 'v1', // v1
        'layout' => 'v1', // v1
        'card' => 'v1', // v1
    ],

    // ─── Cab: fleet detail sections ──────────────────────────────────────────

    'cab_fleet_detail' => [
        'layout' => 'v1', // v1
        'gallery' => 'v1', // v1
        'booking' => 'v1', // v1
    ],

    // NOTE: Ecom UI version groups (ecom_home, shop_*, stock_serial_numbers) are
    // NOT defined here. They are owned by susheelbhai/laravel-ecom and merged into
    // this file at publish time by VersionSwitcherConfigGenerator — only for the
    // ecom features that are actually published. Keeping them out of this basekit
    // template avoids dead config keys in basekit-only installs.

    // ─── Pagination type per page (role > feature) ──────────────────────────
    // Options: classic, infinite, load_more

    'pagination' => [
        'user' => [
            'blog' => 'load_more',
            'service' => 'infinite',
            'product' => 'infinite',
            'cab_routes' => 'load_more',
            'cab_fleet' => 'classic',
        ],
        'admin' => [
            'blog' => 'classic',
            'service' => 'classic',
            'product' => 'classic',
            'cab_routes' => 'classic',
            'cab_vehicles' => 'classic',
            'cab_enquiries' => 'classic',
        ],
    ],

];
