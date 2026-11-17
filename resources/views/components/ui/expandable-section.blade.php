@props(['maxHeight' => '100px'])

<div x-data="{ expanded: false }">
    <div
        class="relative overflow-hidden transition-all duration-300"
        :style="expanded ? '' : 'max-height: {{ $maxHeight }}'"
    >
        {{ $slot }}

        {{-- Gradient fade overlay when collapsed --}}
        <div
            x-show="!expanded"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-card to-transparent"
        ></div>
    </div>

    <button
        type="button"
        @click="expanded = !expanded"
        class="mt-2 text-sm font-medium text-primary cursor-pointer"
    >
        <span x-text="expanded ? 'Show less' : 'Show more'"></span>
    </button>
</div>
