{{-- Guest Default Auth Split Layout --}}
{{-- Two-column split auth page: branding panel + form panel for guest users --}}

@props([
    'title' => '',
    'description' => '',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance ?? config('app.appearance_default', 'light') }}" @class(['dark' => ($appearance ?? config('app.appearance_default', 'light')) == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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

    <title>{{ $title ? $title . ' — ' : '' }}{{ config('app.name', 'Laravel') }}</title>
    {!! $head ?? '' !!}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">

        {{-- Left Panel: Branding (hidden on mobile) --}}
        <div class="relative hidden h-full flex-col bg-sidebar p-10 text-sidebar-foreground lg:flex dark:border-r dark:border-border">
            <div class="absolute inset-0 bg-sidebar"></div>

            {{-- Logo and Site Name --}}
            <a href="{{ route('home') }}" class="relative z-20 flex cursor-pointer items-center text-lg font-medium">
                @if(view()->exists('components.layout.app-logo-icon'))
                    <span class="mr-2">
                        @include('components.layout.app-logo-icon', ['class' => 'size-8 fill-current text-sidebar-foreground'])
                    </span>
                @else
                    <svg class="mr-2 size-8 fill-current text-sidebar-foreground" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                @endif
                {{ config('app.name', 'Laravel') }}
            </a>

            {{-- Quote / Tagline --}}
            @php
                $quote = $quote ?? (isset($sharedData['quote']) ? $sharedData['quote'] : null);
            @endphp
            @if($quote)
                <div class="relative z-20 mt-auto">
                    <blockquote class="space-y-2">
                        <p class="text-lg">&ldquo;{{ $quote['message'] ?? '' }}&rdquo;</p>
                        <footer class="text-sm opacity-75">{{ $quote['author'] ?? '' }}</footer>
                    </blockquote>
                </div>
            @endif
        </div>

        {{-- Right Panel: Auth Form --}}
        <div class="flex w-full items-center justify-center bg-background p-8 lg:p-8">
            <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
                {{-- Mobile Logo (visible only on small screens) --}}
                <a href="{{ route('home') }}" class="relative z-20 flex cursor-pointer items-center justify-center lg:hidden">
                    @if(view()->exists('components.layout.app-logo-icon'))
                        @include('components.layout.app-logo-icon', ['class' => 'h-10 fill-current text-foreground sm:h-12'])
                    @else
                        <svg class="h-10 fill-current text-foreground sm:h-12" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    @endif
                </a>

                {{-- Title and Description --}}
                <div class="flex flex-col items-start gap-2 text-left sm:items-center sm:text-center">
                    @if($title)
                        <h1 class="text-xl font-medium text-foreground">{{ $title }}</h1>
                    @endif
                    @if($description)
                        <p class="text-sm text-balance text-muted-foreground">{{ $description }}</p>
                    @endif
                </div>

                {{-- Form Content --}}
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
