{{--
    App Logo Component
    Props:
        $size - sm|md|lg (default: md)
        $class - optional additional CSS classes
    Renders the application logo image from settings, or falls back to app name/initial.
--}}
@php
    $size = $size ?? 'md';
    $class = $class ?? '';

    $sizeMap = [
        'sm' => 'h-6',
        'md' => 'h-8',
        'lg' => 'h-10',
    ];
    $sizeClass = $sizeMap[$size] ?? $sizeMap['md'];

    $logoDark = config('app.dark_logo');
    $logoLight = config('app.light_logo');
    $squareDark = config('app.square_dark_logo') ?: $logoDark;
    $squareLight = config('app.square_light_logo') ?: $logoLight;

    $appName = config('app.name', 'App');
    $initial = mb_strtoupper(mb_substr($appName, 0, 1));
@endphp

@if ($logoDark || $logoLight)
    <img
        src="{{ asset($logoLight ?? $logoDark) }}"
        alt="{{ $appName }} Logo"
        class="{{ $sizeClass }} w-auto object-contain {{ $class }}"
        data-logo-dark="{{ $logoDark ? asset($logoDark) : '' }}"
        data-logo-light="{{ $logoLight ? asset($logoLight) : '' }}"
        data-logo-square-dark="{{ $squareDark ? asset($squareDark) : '' }}"
        data-logo-square-light="{{ $squareLight ? asset($squareLight) : '' }}"
    />
@else
    <div class="flex items-center justify-center {{ $sizeClass }} w-auto gap-2 {{ $class }}">
        <span class="flex items-center justify-center h-8 w-8 rounded-div bg-primary text-primary-foreground font-bold text-sm">
            {{ $initial }}
        </span>
        <span class="text-sm font-semibold text-foreground truncate">{{ $appName }}</span>
    </div>
@endif
