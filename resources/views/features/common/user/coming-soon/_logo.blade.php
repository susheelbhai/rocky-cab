@php
    $logoClass = $logoClass ?? 'h-12 w-auto object-contain';
    $logoWrapClass = $logoWrapClass ?? '';
@endphp
@if ($logoUrl)
    <img src="{{ $logoUrl }}" alt="{{ $appName }}" class="{{ $logoClass }}">
@else
    <div class="rounded-div flex h-[70px] w-[70px] items-center justify-center border border-white/12 bg-white/8 text-[28px] font-bold shadow-xl {{ $logoWrapClass }}">
        {{ $logoMark }}
    </div>
@endif
