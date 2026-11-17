{{-- Guest Default Auth Card Layout --}}
{{-- Centered card-based authentication page for guest users --}}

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
    <div class="flex min-h-svh flex-col items-center justify-center gap-6 bg-muted p-6 md:p-10">
        <div class="flex w-full max-w-md flex-col gap-6">
            {{-- App Logo --}}
            <a href="{{ route('home') }}" class="flex cursor-pointer items-center gap-2 self-center font-medium">
                <div class="flex h-9 w-9 items-center justify-center">
                    @if(view()->exists('components.layout.app-logo-icon'))
                        @include('components.layout.app-logo-icon', ['class' => 'size-9 fill-current text-black dark:text-white'])
                    @else
                        <svg class="size-9 fill-current text-foreground" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    @endif
                </div>
            </a>

            {{-- Card --}}
            <div class="flex flex-col gap-6">
                <div class="rounded-div border border-border bg-card text-card-foreground shadow-sm">
                    {{-- Card Header --}}
                    <div class="px-10 pt-8 pb-0 text-center">
                        @if($title)
                            <h1 class="text-xl font-semibold tracking-tight text-foreground">{{ $title }}</h1>
                        @endif
                        @if($description)
                            <p class="mt-2 text-sm text-muted-foreground">{{ $description }}</p>
                        @endif
                    </div>

                    {{-- Card Content --}}
                    <div class="px-10 py-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
