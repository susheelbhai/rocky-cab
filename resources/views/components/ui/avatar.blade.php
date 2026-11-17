@props(['src' => null, 'name' => '', 'size' => 'md'])

@php
    $sizeClasses = match($size) {
        'sm' => 'w-8 h-8 text-xs',
        'lg' => 'w-12 h-12 text-base',
        default => 'w-10 h-10 text-sm',
    };

    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

@if($src)
    <img
        src="{{ $src }}"
        alt="{{ $name }}"
        class="rounded-full object-cover {{ $sizeClasses }}"
    />
@else
    <span class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground font-medium {{ $sizeClasses }}">
        {{ $initials }}
    </span>
@endif
