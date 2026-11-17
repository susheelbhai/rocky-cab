{{-- Auth Split Layout: two-column split authentication page layout with branding panel --}}
@props([
    'title' => '',
    'description' => '',
])

@php
    $appearance = $appearance ?? config('app.appearance_default', 'light');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance }}" @class(['dark' => $appearance == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        (function() {
            var stored = null;
            try { stored = localStorage.getItem('appearance'); } catch (e) {}
            const appearance = stored || document.documentElement.dataset.appearance || 'light';
            document.documentElement.setAttribute('data-appearance', appearance);
            if (appearance === 'dark') {
                document.documentElement.classList.add('dark');
            } else if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    {!! $head ?? '' !!}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
        @include('components.ui.flash-message-handler')

        {{-- Left panel: branding (hidden on mobile) --}}
        <div class="relative hidden h-full flex-col bg-sidebar p-10 text-sidebar-foreground lg:flex dark:border-r dark:border-border">
            <div class="absolute inset-0 bg-zinc-900"></div>

            {{-- Logo and app name --}}
            <a href="{{ route('home') }}" class="relative z-20 flex cursor-pointer items-center text-lg font-medium text-white">
                @include('themes.admin_default.app.components.app-logo', ['class' => 'mr-2 fill-current text-white'])
                {{ config('app.name', 'Laravel') }}
            </a>

            {{-- Quote / tagline --}}
            @if(!empty($quote))
                <div class="relative z-20 mt-auto">
                    <blockquote class="space-y-2">
                        <p class="text-lg text-white">&ldquo;{{ $quote['message'] ?? '' }}&rdquo;</p>
                        <footer class="text-sm text-neutral-300">{{ $quote['author'] ?? '' }}</footer>
                    </blockquote>
                </div>
            @endif
        </div>

        {{-- Right panel: form content --}}
        <div class="w-full bg-background lg:p-8">
            <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
                {{-- Mobile logo (shown only on small screens) --}}
                <a href="{{ route('home') }}" class="relative z-20 flex cursor-pointer items-center justify-center lg:hidden">
                    @include('themes.admin_default.app.components.app-logo', ['class' => 'h-10 fill-current text-foreground sm:h-12'])
                </a>

                {{-- Title and description --}}
                <div class="flex flex-col items-start gap-2 text-left sm:items-center sm:text-center">
                    @if($title)
                        <h1 class="text-xl font-medium text-foreground">{{ $title }}</h1>
                    @endif

                    @if($description)
                        <p class="text-sm text-balance text-muted-foreground">{{ $description }}</p>
                    @endif
                </div>

                {{-- Form content --}}
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
