{{-- Guest application shell with sidebar navigation layout --}}
{{-- Alpine.js for sidebar collapse on mobile --}}
@props(['navLinks' => [], 'sidebarLinks' => []])

@php
    $sidebarLinks = $sidebarLinks ?: config('guest_nav_links', [
        ['name' => 'Home', 'url' => route('home'), 'icon' => 'fa-house'],
        ['name' => 'About', 'url' => route('about'), 'icon' => 'fa-circle-info'],
        ['name' => 'Contact', 'url' => route('contact'), 'icon' => 'fa-envelope'],
    ]);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance ?? config('app.appearance_default', 'light') }}" @class(['dark' => ($appearance ?? config('app.appearance_default', 'light')) == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="icon" href="{{ asset(config('app.favicon', 'images/no-image.svg')) }}" sizes="any">

    {{-- Font Awesome for icons --}}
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

    {{ $head ?? '' }}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-background text-foreground" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Mobile sidebar overlay --}}
        <div
            x-show="sidebarOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            x-cloak
            class="fixed inset-0 z-40 cursor-pointer bg-black/50 md:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 border-r border-border bg-sidebar text-sidebar-foreground transition-transform duration-200 md:relative md:z-auto md:translate-x-0"
        >
            {{-- Sidebar header with logo --}}
            <div class="flex h-16 items-center justify-between border-b border-border px-4">
                <a href="{{ route('home') }}" class="cursor-pointer flex-shrink-0">
                    @if(config('app.logo'))
                        <img src="{{ asset(config('app.logo')) }}" alt="{{ config('app.name') }}" class="h-8 w-auto" />
                    @else
                        <span class="text-lg font-bold text-sidebar-foreground">{{ config('app.name') }}</span>
                    @endif
                </a>

                {{-- Close button (mobile) --}}
                <button
                    @click="sidebarOpen = false"
                    class="cursor-pointer text-muted-foreground hover:text-foreground md:hidden"
                    aria-label="Close sidebar"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Sidebar navigation links --}}
            <nav class="flex-1 space-y-1 px-3 py-4">
                @foreach($sidebarLinks as $link)
                    <a
                        href="{{ data_get($link, 'url', '#') }}"
                        @class([
                            'flex cursor-pointer items-center gap-3 rounded-div px-3 py-2 text-sm font-medium transition-colors',
                            'bg-accent text-accent-foreground' => request()->url() === data_get($link, 'url'),
                            'text-sidebar-foreground hover:bg-accent hover:text-accent-foreground' => request()->url() !== data_get($link, 'url'),
                        ])
                    >
                        @if(data_get($link, 'icon'))
                            <i class="fa-solid {{ data_get($link, 'icon') }} w-5 text-center text-sm" aria-hidden="true"></i>
                        @endif
                        <span>{{ data_get($link, 'name', 'Link') }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Sidebar footer --}}
            <div class="border-t border-border p-4">
                @relativeInclude('auth-section')
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex flex-1 flex-col">
            {{-- Mobile top bar with hamburger --}}
            <header class="flex h-16 items-center gap-4 border-b border-border bg-background px-4 md:hidden">
                <button
                    @click="sidebarOpen = true"
                    class="cursor-pointer text-foreground"
                    aria-label="Open sidebar"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="cursor-pointer">
                    @if(config('app.logo'))
                        <img src="{{ asset(config('app.logo')) }}" alt="{{ config('app.name') }}" class="h-8 w-auto" />
                    @else
                        <span class="text-lg font-bold text-foreground">{{ config('app.name') }}</span>
                    @endif
                </a>
            </header>

            {{-- Flash messages --}}
            @include('components.ui.flash-message-handler')

            {{-- Page content --}}
            <main class="flex-1 p-4 md:p-6">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            @relativeInclude('footer.active')
        </div>
    </div>

    @livewireScripts
</body>
</html>
