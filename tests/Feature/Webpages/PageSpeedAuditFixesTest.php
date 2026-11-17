<?php

/*
|--------------------------------------------------------------------------
| PageSpeed Audit Fixes — Property 1: Bug Condition exploration test
|--------------------------------------------------------------------------
|
| Spec: .kiro/specs/pagespeed-audit-fixes (bugfix workflow).
|
| This test encodes the EXPECTED CORRECTED behavior (Expected clauses
| 2.1–2.10 / Fixes A–H) as assertions against this project's source
| files. Because these are deterministic markup/render defects and a full
| headless-browser render harness is impractical here, we assert directly on
| the source file contents — the same source-level pattern used by
| LegacySliderRemovedTest / RouteNameInvariantTest in this suite.
|
| METHODOLOGY (bugfix exploration test):
|   - On the CURRENT (UNFIXED) package source this test MUST FAIL. Each
|     failing assertion is a counterexample proving the matching defect
|     (1.1–1.10) exists.
|   - After Fixes A–H are applied (task 3.x) this same test PASSES,
|     confirming every defect is corrected.
|   - DO NOT fix the test or the code from this task.
|
| Active versionSwitcher variants observed for 1.7/1.8/1.9 (verified in
| config/versionSwitcher.php): header `regular` (default), features `v1`,
| footer `version2`. All assertions diff PACKAGE SOURCE, never a stale
| published host copy.
|
*/

/**
 * Read a project source file, failing loudly if it is missing.
 *
 * Callers pass the original package-relative path; it is mapped to the
 * published location inside this project (the package itself is removed).
 */
$readSource = function (string $relative): string {
    $relative = ltrim($relative, '/');
    $relative = match (true) {
        str_starts_with($relative, 'resources/react_views/') => 'resources/views/'.substr($relative, strlen('resources/react_views/')),
        str_starts_with($relative, 'assets/root/') => substr($relative, strlen('assets/root/')),
        str_starts_with($relative, 'src/') => 'app/'.substr($relative, strlen('src/')),
        default => $relative,
    };

    $path = base_path($relative);
    expect(is_file($path))->toBeTrue("Expected project source file to exist: {$path}");

    return (string) file_get_contents($path);
};

// ─────────────────────────────────────────────────────────────────────────
// Preconditions — confirm the active versionSwitcher variants for 1.7/1.8/1.9
// ─────────────────────────────────────────────────────────────────────────

test('active versionSwitcher variants are header regular, features hidden, footer version2', function () {
    expect(config('versionSwitcher.theme.header'))->toBe('regular');
    expect(config('versionSwitcher.home.features'))->toBe('');
    expect(config('versionSwitcher.theme.footer'))->toBe('version2');
});

// ─────────────────────────────────────────────────────────────────────────
// 1.1 / 2.1 — font stylesheet non-render-blocking + display=swap + <noscript>
// 1.2 / 2.2 — crossorigin preconnect companion
// 1.5 / 2.5 — home hero image preload
// 1.3 / 2.3 — deferred Font Awesome <link> + <noscript>
// 1.10 / 2.10 — Google Analytics + Facebook Pixel loaded lazily (not eagerly)
// ─────────────────────────────────────────────────────────────────────────

test('guest head loads the bunny font non-render-blocking with display=swap and a <noscript> fallback (2.1)', function () use ($readSource) {
    $head = $readSource('resources/react_views/app.blade.php');

    // Corrected head defers the font <link> via media="print" onload swap...
    // Font <link> must be non-render-blocking (media="print" onload).
    expect($head)->toContain('media="print"');
    // Font URL must include &display=swap.
    expect($head)->toMatch('/fonts\.bunny\.net\/css\?family=[^"]*display=swap/');
    // ...and provides a <noscript> blocking fallback for JS-disabled clients (3.2).
    // Head must include a <noscript> font fallback.
    expect($head)->toContain('<noscript>');
});

test('guest head has a crossorigin bunny preconnect companion (2.2)', function () use ($readSource) {
    $head = $readSource('resources/react_views/app.blade.php');

    // Head must include a crossorigin preconnect companion to fonts.bunny.net.
    expect($head)->toMatch(
        '/<link\s+rel="preconnect"\s+href="https:\/\/fonts\.bunny\.net"\s+crossorigin\s*\/?>/'
    );
});

test('ssr entry assigns ziggy route without a generic on the left-hand side', function () use ($readSource) {
    $ssr = $readSource('resources/js/ssr.tsx');

    expect($ssr)->toContain('globalThis');
    expect($ssr)->toContain('ssrListenPort');
    expect($ssr)->toContain('INERTIA_SSR_URL');
    expect($ssr)->toContain('AppearanceProvider');
    expect($ssr)->not->toContain('global.route<RouteName> =');
});

test('vite config builds an Inertia SSR bundle on a dedicated entry', function () use ($readSource) {
    $vite = $readSource('assets/root/vite.config.js');

    expect($vite)->toContain("ssr: 'resources/js/ssr.tsx'");
    expect($vite)->toContain("ssrOutputDirectory: 'bootstrap/ssr'");
});

test('home hero v1 paints the LCP background as an img with srcset and async decode', function () use ($readSource) {
    $tsx = $readSource('resources/js/pages/webpages/user/home/hero/v1.tsx');
    $img = $readSource('resources/js/pages/webpages/user/home/hero/hero-background-image.tsx');
    $blade = $readSource('resources/views/features/webpages/user/home/hero/_slide.blade.php');
    $bladeImg = $readSource('resources/views/features/webpages/user/home/hero/_background_img.blade.php');

    expect($tsx)->toContain('min-h-[70svh]');
    expect($tsx)->not->toContain('backgroundImage: `url("${slide.background_image}")`');
    expect($img)->toContain('srcSet={slide.background_image_srcset || undefined}');
    expect($img)->toContain("sizes={slide.background_image_srcset ? (slide.background_image_sizes || '100vw') : undefined}");
    expect($img)->toContain('decoding="async"');
    expect($img)->not->toContain('fetchPriority');
    expect($blade)->toContain('features.webpages.user.home.hero._background_img');
    expect($blade)->toContain('min-h-[70svh]');
    expect($bladeImg)->toContain('srcset=');
    expect($bladeImg)->toContain('sizes=');
    expect($bladeImg)->toContain('decoding="async"');
    expect($bladeImg)->not->toContain('fetchpriority');
});

test('guest head emits media-specific hero image preloads for the home render (2.5)', function () use ($readSource) {
    $head = $readSource('resources/react_views/app.blade.php');

    expect($head)->toContain('webpages/user/home/index');
    expect($head)->toContain('heroLcpPreloads');
    expect($head)->toMatch(
        '/<link\s+rel="preload"\s+as="image"/'
    );
    expect($head)->toContain('fetchpriority="high"');
    expect($head)->not->toContain('type="image/webp"');
});

test('home document defers the vite stylesheet so it does not block first paint', function () {
    $html = $this->get(route('home'))->assertOk()->getContent();

    expect($html)->toMatch('/<link[^>]*href="[^"]*\/build\/assets\/[^"]+\.css"[^>]*media="print"[^>]*onload="this\.media=\'all\'"/');
    expect($html)->not->toContain('<iframe');
    expect($html)->not->toMatch('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i');
});

test('homepage vite wiring lowers script priority and keeps default modulepreload', function () use ($readSource) {
    $provider = $readSource('src/Providers/AppServiceProvider.php');

    expect($provider)->toContain('useScriptTagAttributes');
    expect($provider)->toContain("routeIs('home')");
    expect($provider)->toContain("'fetchpriority' => 'low'");
    expect($provider)->toContain('useStyleTagAttributes');
    expect($provider)->toContain("'media' => 'print'");
    expect($provider)->toContain("this.media='all'");
    expect($provider)->not->toContain('usePreloadTagAttributes');
});

test('guest head loads Font Awesome deferred with a <noscript> fallback (2.3)', function () use ($readSource) {
    $head = $readSource('resources/react_views/app.blade.php');

    // Head must include a deferred Font Awesome <link>.
    expect($head)->toContain('font-awesome');
    // Head Font Awesome version must be 7.3.1 (matches the hook).
    expect($head)->toContain('7.3.1');
    // A <noscript> FA fallback in addition to the font one.
    expect(substr_count($head, '<noscript>'))->toBeGreaterThanOrEqual(2);
});

test('guest head does NOT load Google Analytics or the Facebook Pixel eagerly (2.10)', function () use ($readSource) {
    $head = $readSource('resources/react_views/app.blade.php');

    // The eager GA tag <script async src="…gtag/js…"> must be gone (replaced by a lazy loader).
    expect($head)->not->toMatch(
        '/<script\s+async\s+src="https:\/\/www\.googletagmanager\.com\/gtag\/js/'
    );

    // The lazy loader registers the interaction event names in a .forEach array
    // and attaches them via window.addEventListener(e, loadGtag, { once, passive }).
    expect($head)->toMatch("/\['scroll','mousemove','touchstart','keydown','click'\]\.forEach/");
    expect($head)->toMatch('/window\.addEventListener\(\s*e\s*,\s*loadGtag\s*,\s*\{[^}]*once:\s*true[^}]*passive:\s*true[^}]*\}\s*\)/');
    // GA/pixel lazy loader must include an idle timeout fallback (~4s).
    expect($head)->toContain('setTimeout(loadGtag, 4000)');

    // Preservation signal (3.4/3.5): GA config + pixel init still present inside guards.
    // GA config call must be preserved.
    expect($head)->toContain("gtag('config'");
    // Facebook Pixel init must be preserved.
    expect($head)->toContain("fbq('init'");
});

// ─────────────────────────────────────────────────────────────────────────
// 1.4 / 2.4 — Font Awesome hook must not double-load
// ─────────────────────────────────────────────────────────────────────────

test('useFontAwesome hook guards against a pre-existing Font Awesome link and matches 7.3.1 (2.4)', function () use ($readSource) {
    $hook = $readSource('resources/js/hooks/use-font-awesome.ts');

    // Hook must early-return when a Font Awesome <link> already exists (no double-load).
    expect($hook)->toContain(
        'link[href*="font-awesome"]'
    );
    // Hook FA CDN must be bumped to 7.3.1 to match the head.
    expect($hook)->toContain('7.3.1');
    // Hook must not keep the mismatched 6.5.1 FA version.
    expect($hook)->not->toContain('6.5.1');
});

// ─────────────────────────────────────────────────────────────────────────
// 1.6 / 2.6 — all four map iframes have a non-empty, config-driven title
// ─────────────────────────────────────────────────────────────────────────

test('theme google-map TSX iframe has a config-driven title (2.6)', function () use ($readSource) {
    $src = $readSource('resources/js/themes/guest_default/app/google-map/index.tsx');

    expect($src)->toContain('useHasInteracted');
    expect($src)->toContain('showMap ?');
    expect($src)->toContain('<iframe');
    expect($src)->toContain('title="Office location on Google Maps"');
    // Map title must not hardcode the reference tenant name.
    expect($src)->not->toContain('Digamite');
});

test('theme google-map Blade iframe has a config-driven title (2.6)', function () use ($readSource) {
    $src = $readSource('resources/views/themes/guest_default/app/google-map/version1.blade.php');

    expect($src)->toContain("document.createElement('iframe')");
    expect($src)->not->toContain('<iframe');
    expect($src)->toContain('Office location on Google Maps');
    // Map title must not hardcode the reference tenant name.
    expect($src)->not->toContain('Digamite');
});

test('contact map v1 TSX iframe has a config-driven title (2.6)', function () use ($readSource) {
    $src = $readSource('resources/js/pages/webpages/user/contact/map/v1.tsx');

    expect($src)->toContain('useHasInteracted');
    expect($src)->toContain('<iframe');
    expect($src)->toContain('title="Office location on Google Maps"');
    // Map title must not hardcode the reference tenant name.
    expect($src)->not->toContain('Digamite');
});

test('contact map v1 Blade iframe has a config-driven title (2.6)', function () use ($readSource) {
    $src = $readSource('resources/views/features/webpages/user/contact/map/v1.blade.php');

    expect($src)->toContain("document.createElement('iframe')");
    expect($src)->not->toContain('<iframe');
    expect($src)->toContain('Office location on Google Maps');
    // Map title must not hardcode the reference tenant name.
    expect($src)->not->toContain('Digamite');
});

// ─────────────────────────────────────────────────────────────────────────
// 1.7 / 2.7 — default header hamburger buttons carry an aria-label (TSX)
// ─────────────────────────────────────────────────────────────────────────

test('default regular header hamburger button has an aria-label (2.7)', function () use ($readSource) {
    $src = $readSource('resources/js/themes/guest_default/app/header/default/regular.tsx');

    // regular.tsx hamburger button must have aria-label="Toggle mobile menu".
    expect($src)->toContain('aria-label="Toggle mobile menu"');
});

test('default sticky header hamburger button has an aria-label (2.7)', function () use ($readSource) {
    $src = $readSource('resources/js/themes/guest_default/app/header/default/sticky.tsx');

    // sticky.tsx hamburger button must have aria-label="Toggle mobile menu".
    expect($src)->toContain('aria-label="Toggle mobile menu"');
});

// ─────────────────────────────────────────────────────────────────────────
// 1.8 / 2.8 — features v1 card title uses <h3> (not <h4>)
// ─────────────────────────────────────────────────────────────────────────

test('features v1 TSX card title uses h3 not h4 (2.8)', function () use ($readSource) {
    $src = $readSource('resources/js/pages/webpages/user/home/features/v1.tsx');

    // features v1 TSX card title must be <h3>.
    expect($src)->toContain('<h3 className="mt-2 text-sm font-semibold">');
    // features v1 TSX card title must not be <h4>.
    expect($src)->not->toContain('<h4 className="mt-2 text-sm font-semibold">');
});

test('features v1 Blade card title uses h3 not h4 (2.8)', function () use ($readSource) {
    $src = $readSource('resources/views/features/webpages/user/home/features/v1.blade.php');

    // features v1 Blade card title must be <h3>.
    expect($src)->toContain('<h3 class="mt-2 text-sm font-semibold">');
    // features v1 Blade card title must not be <h4>.
    expect($src)->not->toContain('<h4 class="mt-2 text-sm font-semibold">');
});

// ─────────────────────────────────────────────────────────────────────────
// 1.9 / 2.9 — footer version2 body/link/meta uses text-footer-foreground/70
// ─────────────────────────────────────────────────────────────────────────

test('footer version2 TSX body/link/meta uses the footer-scoped contrast token (2.9)', function () use ($readSource) {
    $src = $readSource('resources/js/themes/guest_default/app/footer/version2.tsx');

    // footer version2 TSX must use text-footer-foreground/70 for body/link/meta text.
    expect($src)->toContain('text-footer-foreground/70');
    // footer version2 TSX must not use the low-contrast text-muted-foreground token.
    expect($src)->not->toContain('text-muted-foreground');
});

test('footer version2 Blade body/link/meta uses the footer-scoped contrast token (2.9)', function () use ($readSource) {
    $src = $readSource('resources/views/themes/guest_default/app/footer/version2.blade.php');

    // footer version2 Blade must use text-footer-foreground/70 for body/link/meta text.
    expect($src)->toContain('text-footer-foreground/70');
    // footer version2 Blade must not use the low-contrast text-muted-foreground token.
    expect($src)->not->toContain('text-muted-foreground');
});
