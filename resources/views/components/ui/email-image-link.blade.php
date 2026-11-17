@props([
    'variant' => 'plain',
    'color' => '174491',
    'fontSize' => 14,
    'fontWeight' => null,
    'imgClass' => 'inline-block h-4 w-auto max-w-[280px]',
])
@php
    $address = trim((string) config('app.email'));
    $at = strrpos($address, '@');
    $user = $at ? substr($address, 0, $at) : '';
    $domain = $at ? substr($address, $at + 1) : '';
    $query = array_filter([
        'v' => $variant,
        'c' => ltrim((string) $color, '#'),
        's' => $fontSize,
        'w' => $fontWeight,
    ], static fn ($value) => $value !== null && $value !== '');
    $src = route('public.email.svg').($query === [] ? '' : '?'.http_build_query($query));
@endphp
@if ($user !== '' && $domain !== '')
    <a
        href="#email"
        data-user="{{ $user }}"
        data-domain="{{ $domain }}"
        {{ $attributes->merge(['class' => 'inline-flex cursor-pointer items-center']) }}
        x-data
        @click.prevent="window.location.href = 'mail' + 'to:' + $el.dataset.user + '@' + $el.dataset.domain"
    >
        <img src="{{ $src }}" alt="Email address" width="360" height="24" class="{{ $imgClass }}" loading="lazy">
    </a>
@endif
