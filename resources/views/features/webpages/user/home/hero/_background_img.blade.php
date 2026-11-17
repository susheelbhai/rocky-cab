@php
    $isLcp = $isLcp ?? false;
    $heroImgClass = $heroImgClass ?? 'absolute inset-0 h-full w-full object-cover';
@endphp
@if(!empty($slide['background_image']))
    <img
        src="{{ $slide['background_image'] }}"
        @if(!empty($slide['background_image_srcset']))
            srcset="{{ $slide['background_image_srcset'] }}"
            sizes="{{ $slide['background_image_sizes'] ?? '100vw' }}"
        @endif
        alt="{{ trim((string) ($slide['heading'] ?? '')) !== '' ? $slide['heading'] : 'Hero' }}"
        @if(trim((string) ($slide['heading'] ?? '')) !== '') aria-hidden="true" @endif
        width="1920"
        height="1080"
        @if(!empty($isLcp)) loading="eager" @else loading="lazy" @endif
        decoding="async"
        class="{{ $heroImgClass }}"
    >
@endif
