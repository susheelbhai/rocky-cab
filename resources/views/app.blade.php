<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-appearance="{{ $appearance ?? config('app.appearance_default', 'light') }}"
    data-ga-id="{{ config('app.google_analytics_id') }}"
    @class(['dark' => ($appearance ?? config('app.appearance_default', 'light')) == 'dark'])
>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = document.documentElement.dataset.appearance || 'light';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        <link rel="icon" href="{{ config('app.favicon', 'Favicon') }}" sizes="any">
        <link rel="icon" href="{{ config('app.favicon', 'Favicon') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>

        @php
            $heroLcpPreloads = ($page['component'] ?? '') === 'webpages/user/home/index'
                ? ($page['props']['heroLcpPreloads'] ?? [])
                : [];
        @endphp
        @foreach ($heroLcpPreloads as $heroLcpPreload)
            @if (is_array($heroLcpPreload) && is_string($heroLcpPreload['href'] ?? null) && $heroLcpPreload['href'] !== '')
                <link
                    rel="preload"
                    as="image"
                    href="{{ $heroLcpPreload['href'] }}"
                    @if (! empty($heroLcpPreload['media'])) media="{{ $heroLcpPreload['media'] }}" @endif
                    fetchpriority="high"
                >
            @endif
        @endforeach

        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
        <noscript><link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" /></noscript>

        @if (is_string(config('app.google_analytics_id')) && trim((string) config('app.google_analytics_id')) !== '')
            @php
                $googleAnalyticsId = trim((string) config('app.google_analytics_id'));
            @endphp
            <!-- Google tag (gtag.js) — loaded lazily on first interaction or after idle -->
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());

                gtag('config', document.documentElement.dataset.gaId);

                (function () {
                    var loaded = false;
                    function loadGtag() {
                        if (loaded) return; loaded = true;
                        var s = document.createElement('script');
                        s.async = true;
                        s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(document.documentElement.dataset.gaId);
                        document.head.appendChild(s);
                    }
                    ['scroll','mousemove','touchstart','keydown','click'].forEach(function (e) {
                        window.addEventListener(e, loadGtag, { once: true, passive: true });
                    });
                    setTimeout(loadGtag, 4000);
                })();
            </script>
        @endif

        @php
            $canonicalUrl = url()->current();
            $appName = (string) config('app.name');
            $sameAs = array_values(array_filter(array_map(static fn ($v) => is_string($v) ? trim($v) : '', [
                config('app.facebook'),
                config('app.instagram'),
                config('app.linkedin'),
                config('app.youtube'),
                config('app.twitter'),
            ])));

            $organizationJsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $appName,
                'url' => $canonicalUrl,
            ];

            if (! empty($sameAs)) {
                $organizationJsonLd['sameAs'] = $sameAs;
            }

            $websiteJsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $appName,
                'url' => $canonicalUrl,
            ];

            $pageStructuredData = is_array($page['props']['structuredData'] ?? null)
                ? $page['props']['structuredData']
                : null;

            $localBusinessJsonLd = ($pageStructuredData['@type'] ?? null) === 'LocalBusiness'
                ? $pageStructuredData
                : \App\Support\LocalBusinessAddress::localBusiness($canonicalUrl);
        @endphp

        <script type="application/ld+json">{!! json_encode($organizationJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <script type="application/ld+json">{!! json_encode($websiteJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @if ($localBusinessJsonLd)
            <script type="application/ld+json">{!! json_encode($localBusinessJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif
        @if (($pageStructuredData['@type'] ?? null) === 'FAQPage')
            <script type="application/ld+json">{!! json_encode($pageStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif

        @if (is_string(config('app.facebook_pixel_id')) && trim((string) config('app.facebook_pixel_id')) !== '')
            @php
                $facebookPixelId = trim((string) config('app.facebook_pixel_id'));
            @endphp
            <script>
                (function () {
                    var loaded = false;
                    function loadPixel() {
                        if (loaded) return; loaded = true;
                        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script','https://connect.facebook.net/en_US/fbevents.js');
                        fbq('init','{{ $facebookPixelId }}');
                        fbq('track','PageView');
                    }
                    ['scroll','mousemove','touchstart','keydown','click'].forEach(function (e) {
                        window.addEventListener(e, loadPixel, { once: true, passive: true });
                    });
                    setTimeout(loadPixel, 4000);
                })();
            </script>
        @endif

        @php
            $seo = $page['props']['seo'] ?? [];
            // Fall back to reading from the 'data' prop that controllers already pass
            $pageData = $page['props']['data'] ?? [];
            $seoTitle = is_string($seo['title'] ?? null) ? trim($seo['title']) : '';
            if ($seoTitle === '' && is_array($pageData)) {
                $seoTitle = is_string($pageData['meta_title'] ?? null) ? trim($pageData['meta_title']) : '';
                if ($seoTitle === '') {
                    $seoTitle = is_string($pageData['title'] ?? null) ? trim($pageData['title']) : '';
                }
            }
            $seoDescription = is_string($seo['description'] ?? null) ? trim($seo['description']) : '';
            if ($seoDescription === '' && is_array($pageData)) {
                $seoDescription = is_string($pageData['meta_description'] ?? null) ? trim($pageData['meta_description']) : '';
                if ($seoDescription === '') {
                    $seoDescription = is_string($pageData['short_description'] ?? null) ? trim($pageData['short_description']) : '';
                }
            }
            $seoCanonical = is_string($seo['canonical'] ?? null) ? trim($seo['canonical']) : '';
            $seoImage = is_string($seo['image'] ?? null) ? trim($seo['image']) : '';
            $appName = (string) config('app.name');
            $resolvedTitle = $seoTitle !== '' ? "{$seoTitle} - {$appName}" : $appName;
        @endphp

        <title>{{ $resolvedTitle }}</title>
        <meta property="og:title" content="{{ $resolvedTitle }}">
        <meta name="twitter:title" content="{{ $resolvedTitle }}">
        @if ($seoCanonical !== '')
            <link rel="canonical" href="{{ $seoCanonical }}">
            <meta property="og:url" content="{{ $seoCanonical }}">
        @endif
        @if ($seoDescription !== '')
            <meta name="description" content="{{ $seoDescription }}">
            <meta property="og:description" content="{{ $seoDescription }}">
            <meta name="twitter:description" content="{{ $seoDescription }}">
        @endif
        @if ($seoImage !== '')
            <meta property="og:image" content="{{ $seoImage }}">
            <meta name="twitter:image" content="{{ $seoImage }}">
            <meta name="twitter:card" content="summary_large_image">
        @endif

        @if (($page['component'] ?? '') === 'webpages/user/home/index')
            {{-- Holds a sane first paint while the homepage stylesheet loads asynchronously. --}}
            <style>
                html { background-color: oklch(1 0 0); }
                html.dark { background-color: oklch(0.145 0 0); }
                body { margin: 0; }
            </style>
        @endif

        @routes
        @viteReactRefresh
        @php
            $pageSource = $page['props']['source'] ?? $page['props']['props']['source'] ?? null;
            if ($pageSource === 'larapay') {
                $pageComponent = "vendor/susheelbhai/larapay/resources/js/pages/{$page['component']}.tsx";
            } else {
                $pageComponent = "resources/js/pages/{$page['component']}.tsx";
            }
        @endphp
        @vite(['resources/js/app.tsx', $pageComponent])
        @if (($page['component'] ?? '') === 'webpages/user/home/index' && ! \Illuminate\Support\Facades\Vite::isRunningHot())
            @php
                $homeStylesheets = [];
                $viteManifestPath = public_path('build/manifest.json');
                if (is_file($viteManifestPath)) {
                    $viteManifest = json_decode((string) file_get_contents($viteManifestPath), true);
                    $viteCssFiles = is_array($viteManifest) ? ($viteManifest['resources/js/app.tsx']['css'] ?? []) : [];
                    foreach ($viteCssFiles as $viteCssFile) {
                        if (is_string($viteCssFile) && $viteCssFile !== '') {
                            $homeStylesheets[] = asset('build/'.$viteCssFile);
                        }
                    }
                }
            @endphp
            @foreach ($homeStylesheets as $homeStylesheet)
                <noscript><link rel="stylesheet" href="{{ $homeStylesheet }}"></noscript>
            @endforeach
        @endif
        @inertiaHead

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" media="print" onload="this.media='all'" />
        <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" /></noscript>
    </head>
    <body class="font-sans antialiased">
        @php
            $postalAddress = config('app.postal_address');
        @endphp
        @if (is_array($postalAddress) && ! empty($postalAddress['streetAddress']))
            <address class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;" itemscope itemtype="https://schema.org/PostalAddress">
                Address
                <span itemprop="streetAddress">{{ $postalAddress['streetAddress'] }}</span>@if (! empty($postalAddress['addressLocality'])), <span itemprop="addressLocality">{{ $postalAddress['addressLocality'] }}</span>@endif@if (! empty($postalAddress['addressRegion'])), <span itemprop="addressRegion">{{ $postalAddress['addressRegion'] }}</span>@endif@if (! empty($postalAddress['postalCode'])) <span itemprop="postalCode">{{ $postalAddress['postalCode'] }}</span>@endif
            </address>
        @endif
        @if (is_string(config('app.facebook_pixel_id')) && trim((string) config('app.facebook_pixel_id')) !== '')
            <noscript>
                <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ trim((string) config('app.facebook_pixel_id')) }}&ev=PageView&noscript=1" alt="" />
            </noscript>
        @endif
        @inertia
    </body>
</html>
