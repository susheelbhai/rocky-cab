@props([
    'title' => '',
    'open' => 'false',
    'maxWidth' => 'md',
])

@php
    $maxWidthClasses = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
    ];
    $widthClass = $maxWidthClasses[$maxWidth] ?? $maxWidthClasses['md'];
@endphp

<div x-data="{ open: {{ $open }} }" @keydown.escape.window="open = false">
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-40 bg-black/50"
        @click="open = false"
        x-cloak
    ></div>

    {{-- Dialog --}}
    <div
        x-show="open"
        x-transition
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div
            class="rounded-div bg-card text-card-foreground border border-border shadow-lg w-full {{ $widthClass }}"
            @click.away="open = false"
        >
            @if($title)
                <header class="flex items-center justify-between border-b border-border px-6 py-4">
                    <h2 class="text-lg font-semibold text-foreground">{{ $title }}</h2>
                    <button
                        @click="open = false"
                        type="button"
                        class="cursor-pointer text-muted-foreground hover:text-foreground"
                        aria-label="Close dialog"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </header>
            @endif

            <div class="p-6">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
