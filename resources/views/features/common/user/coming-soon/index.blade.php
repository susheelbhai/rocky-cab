@php
    $appearance = config('app.appearance_default', 'light');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance }}" @class(['dark' => $appearance == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $heading }} | {{ $appName }}</title>
        <meta name="description" content="{{ $subtitle }}">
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
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div
            class="dark relative min-h-screen overflow-hidden bg-background text-foreground"
            style="background-image: radial-gradient(circle at 20% 20%, color-mix(in oklab, var(--primary) 35%, transparent), transparent 30%), radial-gradient(circle at 80% 80%, color-mix(in oklab, var(--secondary) 35%, transparent), transparent 30%);"
            x-data="{
                liveAt: @js($liveAtIso),
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',
                tick() {
                    if (!this.liveAt) {
                        return;
                    }
                    const distance = new Date(this.liveAt).getTime() - Date.now();
                    if (Number.isNaN(distance) || distance <= 0) {
                        this.days = this.hours = this.minutes = this.seconds = '00';
                        return;
                    }
                    const pad = (value) => String(value).padStart(2, '0');
                    this.days = pad(Math.floor(distance / 86400000));
                    this.hours = pad(Math.floor((distance % 86400000) / 3600000));
                    this.minutes = pad(Math.floor((distance % 3600000) / 60000));
                    this.seconds = pad(Math.floor((distance % 60000) / 1000));
                },
            }"
            x-init="tick(); setInterval(() => tick(), 1000)"
        >
            @include('features.common.user.coming-soon._atmosphere')
            @if(config('versionSwitcher.pages.coming_soon'))
                @relativeInclude(config('versionSwitcher.pages.coming_soon'))
            @endif
        </div>
        <script>
            (function () {
                const liveAt = @js($liveAtIso);
                if (!liveAt) {
                    return;
                }

                const target = Date.parse(liveAt);
                if (Number.isNaN(target)) {
                    return;
                }

                const maxTimeout = 2147483647;
                const schedule = function () {
                    const wait = target - Date.now();
                    if (wait <= 0) {
                        return;
                    }

                    window.setTimeout(function () {
                        if (Date.now() >= target) {
                            window.location.reload();
                            return;
                        }

                        schedule();
                    }, Math.min(wait, maxTimeout));
                };

                schedule();
            })();
        </script>
    </body>
</html>
