@props([
    'side' => 'right',
    'title' => '',
])

@php
    $panelPositions = [
        'right' => 'right-0 top-0 bottom-0 w-80',
        'left' => 'left-0 top-0 bottom-0 w-80',
        'top' => 'top-0 left-0 right-0 h-80',
        'bottom' => 'bottom-0 left-0 right-0 h-80',
    ];
    $panelTransitions = [
        'right' => [
            'enter-start' => 'translate-x-full',
            'enter-end' => 'translate-x-0',
            'leave-start' => 'translate-x-0',
            'leave-end' => 'translate-x-full',
        ],
        'left' => [
            'enter-start' => '-translate-x-full',
            'enter-end' => 'translate-x-0',
            'leave-start' => 'translate-x-0',
            'leave-end' => '-translate-x-full',
        ],
        'top' => [
            'enter-start' => '-translate-y-full',
            'enter-end' => 'translate-y-0',
            'leave-start' => 'translate-y-0',
            'leave-end' => '-translate-y-full',
        ],
        'bottom' => [
            'enter-start' => 'translate-y-full',
            'enter-end' => 'translate-y-0',
            'leave-start' => 'translate-y-0',
            'leave-end' => 'translate-y-full',
        ],
    ];
    $positionClass = $panelPositions[$side] ?? $panelPositions['right'];
    $transition = $panelTransitions[$side] ?? $panelTransitions['right'];
@endphp

<div x-data="{ open: false }" @keydown.escape.window="open = false">
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-40 bg-black/50"
        @click="open = false"
        x-cloak
    ></div>

    {{-- Panel --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="{{ $transition['enter-start'] }}"
        x-transition:enter-end="{{ $transition['enter-end'] }}"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="{{ $transition['leave-start'] }}"
        x-transition:leave-end="{{ $transition['leave-end'] }}"
        x-cloak
        class="fixed z-50 {{ $positionClass }} bg-card border-border border shadow-lg overflow-y-auto"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-border px-4 py-3">
            @if($title)
                <h2 class="text-lg font-semibold text-foreground">{{ $title }}</h2>
            @else
                <span></span>
            @endif
            <button
                @click="open = false"
                type="button"
                class="cursor-pointer text-muted-foreground hover:text-foreground"
                aria-label="Close panel"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        {{-- Content --}}
        <div class="p-4">
            {{ $slot }}
        </div>
    </div>
</div>
