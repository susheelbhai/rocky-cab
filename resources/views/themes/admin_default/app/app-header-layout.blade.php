{{--
    Admin App Header Layout
    Full admin page shell with a top header navigation bar.
    The main content area is below the header with proper padding.

    Props:
        $title - page title (optional)
        $breadcrumbs - array of breadcrumb items (optional)
        $navItems - array of navigation links for the header (optional)
--}}
@php
    $title = $title ?? config('app.name');
    $breadcrumbs = $breadcrumbs ?? [];
    $navItems = $navItems ?? [];
    $appearance = $appearance ?? config('app.appearance_default', 'light');

    $setting = $setting ?? null;
    $appName = config('app.name', 'App');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance }}" @class(['dark' => $appearance == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ $appName }}</title>

    <link rel="icon" href="{{ config('app.favicon', 'Favicon') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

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

    @vite(['resources/css/app.css'])
    @stack('head')
</head>
<body class="min-h-screen bg-background text-foreground overflow-x-hidden">
    <div class="min-h-screen flex flex-col">
        {{-- Fixed/Sticky Header --}}
        <header class="sticky top-0 z-40 w-full border-b border-border bg-header text-header-foreground">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 md:px-6">
                {{-- Logo --}}
                <div class="flex items-center gap-4">
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 cursor-pointer">
                        @relativeInclude('components.app-logo', ['size' => 'md', 'setting' => $setting])
                    </a>

                    {{-- Navigation Links --}}
                    @if (!empty($navItems))
                        <nav class="hidden md:flex items-center gap-1">
                            @foreach ($navItems as $nav)
                                @php
                                    $navActive = false;
                                    if (!empty($nav['route']) && \Illuminate\Support\Facades\Route::has($nav['route'])) {
                                        $navActive = request()->routeIs($nav['route'] . '*');
                                    }
                                @endphp
                                <a
                                    href="{{ !empty($nav['route']) && \Illuminate\Support\Facades\Route::has($nav['route']) ? route($nav['route']) : ($nav['href'] ?? '#') }}"
                                    class="cursor-pointer px-3 py-2 text-sm rounded-button transition-colors
                                        {{ $navActive ? 'bg-accent text-accent-foreground font-medium' : 'text-header-foreground/80 hover:text-header-foreground hover:bg-accent' }}"
                                >
                                    {{ $nav['title'] ?? $nav['name'] ?? '' }}
                                </a>
                            @endforeach
                        </nav>
                    @endif
                </div>

                {{-- Right side: user menu area --}}
                <div class="flex items-center gap-4">
                    @include('components.starter-kit-appearance-toggle')

                    {{-- User menu placeholder --}}
                    @if (isset($headerRight))
                        {{ $headerRight }}
                    @endif
                </div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1">
            <div class="mx-auto w-full max-w-7xl px-4 py-6 md:px-6">
                {{-- Breadcrumbs --}}
                @if (!empty($breadcrumbs))
                    <nav class="mb-4 text-sm text-muted-foreground">
                        @foreach ($breadcrumbs as $i => $crumb)
                            @if ($i > 0)
                                <span class="mx-1">/</span>
                            @endif
                            @if (!empty($crumb['href']) && $crumb['href'] !== '#')
                                <a href="{{ $crumb['href'] }}" class="cursor-pointer hover:text-foreground">{{ $crumb['title'] }}</a>
                            @else
                                <span class="text-foreground">{{ $crumb['title'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif

                {{-- Flash messages --}}
                @include('components.ui.flash-message-handler')

                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
