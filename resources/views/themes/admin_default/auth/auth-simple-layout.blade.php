{{-- Auth Simple Layout: minimal single-column authentication page layout --}}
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
    <div class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10">
        <div class="w-full max-w-sm">
            @include('components.ui.flash-message-handler')

            <div class="flex flex-col gap-2">
                {{-- Logo and title section --}}
                <div class="flex flex-col items-center gap-4">
                    <a href="{{ route('home') }}" class="flex cursor-pointer flex-col items-center gap-2 font-medium">
                        <div class="mb-1 flex items-center justify-center rounded-div">
                            @include('themes.admin_default.app.components.app-logo', ['class' => 'fill-current text-foreground dark:text-white'])
                        </div>
                        <span class="sr-only">{{ $title }}</span>
                    </a>

                    <div class="space-y-2 text-center">
                        @if($title)
                            <h1 class="text-xl font-medium text-foreground">{{ $title }}</h1>
                        @endif

                        @if($description)
                            <p class="text-center text-sm text-muted-foreground">{{ $description }}</p>
                        @endif
                    </div>
                </div>

                {{-- Form content --}}
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
