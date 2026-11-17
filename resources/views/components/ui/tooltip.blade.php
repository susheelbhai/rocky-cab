@props([
    'text' => '',
])

<div x-data="{ show: false }" class="relative inline-block" @mouseenter="show = true" @mouseleave="show = false">
    {{-- Trigger --}}
    {{ $slot }}

    {{-- Tooltip --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        class="absolute bottom-full left-1/2 z-50 mb-2 -translate-x-1/2 rounded-div bg-foreground text-background text-xs px-2 py-1 whitespace-nowrap"
    >
        {{ $text }}
    </div>
</div>
