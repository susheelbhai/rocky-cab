{{-- Shared guest application shell --}}
{{-- Used by app-header-layout and app-banner-layout via @include with $layoutMode --}}

@php $isBanner = ($layoutMode ?? 'header') === 'banner'; @endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance ?? config('app.appearance_default', 'light') }}" @class(['dark' => ($appearance ?? config('app.appearance_default', 'light')) == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="icon" href="{{ asset(config('app.favicon', 'images/no-image.svg')) }}" sizes="any">

    {{-- Font Awesome for social icons — print media so it does not block first paint --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
        media="print"
        onload="this.media='all'"
    />
    <noscript>
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
            integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer"
        />
    </noscript>

    <script>
        (function () {
            var stored = null;
            try { stored = localStorage.getItem('appearance'); } catch (e) {}
            var appearance = stored || document.documentElement.dataset.appearance || 'light';
            document.documentElement.setAttribute('data-appearance', appearance);
            if (appearance === 'dark') {
                document.documentElement.classList.add('dark');
            } else if (appearance === 'system' && window.matchMedia) {
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    <style>
        html { background-color: oklch(1 0 0); }
        html.dark { background-color: oklch(0.145 0 0); }
    </style>

    {{ $head ?? '' }}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@if($isBanner)
<body class="min-h-screen overflow-x-clip bg-background text-foreground"
      x-data="{ totalHeight: 0 }"
      x-init="$nextTick(() => { totalHeight = $refs.bannerTopHeader.offsetHeight + $refs.bannerContent.previousElementSibling.offsetHeight; document.documentElement.style.setProperty('--slide-pt', totalHeight + 'px') })"
      @resize.window="totalHeight = $refs.bannerTopHeader.offsetHeight + $refs.bannerContent.previousElementSibling.offsetHeight; document.documentElement.style.setProperty('--slide-pt', totalHeight + 'px')">
@else
<body class="flex min-h-screen flex-col overflow-x-clip bg-background text-foreground"
      x-data="{ headerHeight: 0 }"
      x-init="$nextTick(() => { headerHeight = ($refs.appTopHeader?.offsetHeight || 0) + ($refs.appMainHeader?.offsetHeight || 0); document.documentElement.style.setProperty('--header-height', headerHeight + 'px') })"
      @resize.window="headerHeight = ($refs.appTopHeader?.offsetHeight || 0) + ($refs.appMainHeader?.offsetHeight || 0); document.documentElement.style.setProperty('--header-height', headerHeight + 'px')">
@endif

    {{-- Top header bar --}}
    @if(config('versionSwitcher.theme.top_header'))
        @if($isBanner)
        <div class="relative z-[60]" x-ref="bannerTopHeader">
            @relativeInclude('top-header.' . config('versionSwitcher.theme.top_header'))
        </div>
        @else
        <div x-ref="appTopHeader">
            @relativeInclude('top-header.' . config('versionSwitcher.theme.top_header'))
        </div>
        @endif
    @elseif($isBanner)
        <div class="hidden" x-ref="bannerTopHeader"></div>
    @endif

    {{-- Main header --}}
    @if(config('versionSwitcher.theme.header'))
        @if($isBanner)
            @relativeInclude('header.banner.' . config('versionSwitcher.theme.header'), ['navLinks' => $navLinks])
        @else
            <div x-ref="appMainHeader" @class(['sticky top-0 z-40' => config('versionSwitcher.theme.header') === 'sticky'])>
                @relativeInclude('header.default.' . config('versionSwitcher.theme.header'), ['navLinks' => $navLinks])
            </div>
        @endif
    @endif

    {{-- Content --}}
    @if($isBanner)
    <div x-ref="bannerContent" :style="'margin-top: -' + totalHeight + 'px'">
    @endif

        @include('components.ui.flash-message-handler')

        <main class="flex-1">
            {{ $slot }}
        </main>

    @if($isBanner)
    </div>
    @endif

    {{-- Appointment --}}
    @if(config('versionSwitcher.theme.appointment'))
        @relativeInclude('appointment.' . config('versionSwitcher.theme.appointment'))
    @endif

    {{-- DPDP consent --}}
    @if(config('versionSwitcher.theme.dpdp_consent') && is_array($dpdpConsent ?? null) && ! empty($dpdpConsent['is_active']) && empty($hasDpdpConsent))
        @relativeInclude('dpdp-consent.active')
    @endif

    {{-- Google Map --}}
    @if(config('versionSwitcher.theme.google_map'))
        @relativeInclude('google-map.version1')
    @endif

    {{-- Footer --}}
    @if(config('versionSwitcher.theme.footer'))
        @relativeInclude('footer.' . config('versionSwitcher.theme.footer'))
    @endif

    {{-- CTA bar --}}
    @if(config('versionSwitcher.theme.cta_bar'))
        @relativeInclude('cta-bar.active')
    @endif

    {{-- Scroll to top --}}
    @if(config('versionSwitcher.theme.scroll_to_top'))
        <x-ui.scroll-to-top-button :variant="config('versionSwitcher.theme.scroll_to_top')" />
    @endif

    @livewireScripts
</body>
</html>
