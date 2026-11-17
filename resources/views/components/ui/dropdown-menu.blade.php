@props([])

<div x-data="{ open: false }" class="relative inline-block">
    {{-- Trigger --}}
    <div @click="open = !open" class="cursor-pointer">
        {{ $trigger }}
    </div>

    {{-- Menu --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.away="open = false"
        x-cloak
        class="absolute left-0 z-50 mt-2 min-w-[8rem] rounded-div bg-card border border-border shadow-md py-1"
    >
        {{ $slot }}
    </div>
</div>
