@props([
    'width' => 'w-full',
    'height' => 'h-4',
    'rounded' => 'rounded-div',
])

<div {{ $attributes->merge(['class' => "animate-pulse bg-muted {$width} {$height} {$rounded}"]) }}></div>
