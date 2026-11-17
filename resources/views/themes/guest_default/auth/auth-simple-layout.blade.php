{{-- Guest Default Auth Simple Layout — split side-image + form, matching Inertia auth-simple-layout --}}
@props([
    'title' => '',
    'description' => '',
])

@php
    $appearance = $appearance ?? config('app.appearance_default', 'light');

    $sideImage = $sideImage ?? null;

    if (! $sideImage && config('features.webpages', false)) {
        $pageAuth = app(\App\Models\Webpages\PageAuth::class)::query()->where('id', 1)->first();
        $sideImage = $pageAuth?->side_image ?: null;
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance }}" @class(['dark' => $appearance == 'dark'])>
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
    <div class="m-auto bg-background2 p-0">
        <x-container class="flex min-h-screen items-center justify-center p-5">
            <div class="flex w-full overflow-hidden rounded-div border border-white">
                <div class="hidden w-1/2 overflow-hidden bg-muted md:flex md:items-center md:justify-center">
                    @if ($sideImage)
                        <img
                            src="{{ $sideImage }}"
                            alt="Auth illustration"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center text-muted-foreground">
                            <span>Welcome back</span>
                        </div>
                    @endif
                </div>

                <div class="flex w-full items-center justify-center bg-background p-6 md:w-1/2 md:p-10">
                    <div class="w-full max-w-sm">
                        <div class="flex flex-col gap-2">
                            @if (filled($title))
                                @include('components.auth.partials.heading', [
                                    'title' => $title,
                                    'description' => $description ?? null,
                                ])
                            @endif

                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
        </x-container>
    </div>
</body>
</html>
