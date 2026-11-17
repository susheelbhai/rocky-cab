@props(['href' => '/', 'class' => 'h-10 w-auto md:h-12'])

@php
    $logoUrl = config('app.dark_logo') ?: ($setting->dark_logo ?? null);
    $logoSrc = $logoUrl ?: asset('images/no-image.svg');
@endphp

<a href="{{ $href }}" class="cursor-pointer flex-shrink-0">
    <img src="{{ $logoSrc }}" alt="{{ config('app.name') }}" width="160" height="48" class="{{ $class }}" />
</a>
