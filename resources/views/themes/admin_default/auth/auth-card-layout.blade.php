{{-- Auth Card Layout: centered card-based authentication page layout --}}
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
    <div class="relative flex min-h-svh flex-col items-center justify-center bg-background2 p-6 md:p-10">
        {{-- Subtle gradient background --}}
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-accent/5"></div>

        @include('components.ui.flash-message-handler')

        <div class="relative flex w-full max-w-md flex-col">
            {{-- Card container --}}
            <div class="rounded-div border border-border bg-card text-card-foreground shadow-lg">
                {{-- Header with logo and title --}}
                <div class="px-8 pt-8 pb-0 text-center">
                    <a href="{{ route('home') }}" class="mx-auto mb-4 flex cursor-pointer items-center justify-center">
                        @include('themes.admin_default.app.components.app-logo', ['class' => 'h-10 w-auto'])
                    </a>

                    @if($title)
                        <h1 class="text-2xl font-semibold tracking-tight text-foreground">{{ $title }}</h1>
                    @endif

                    @if($description)
                        <p class="mx-auto mt-2 max-w-sm text-base leading-relaxed text-muted-foreground">{{ $description }}</p>
                    @endif
                </div>

                {{-- Form content --}}
                <div class="px-8 py-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
