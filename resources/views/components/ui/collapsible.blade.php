@props(['title' => '', 'open' => false])

<div x-data="{ open: {{ $open ? 'true' : 'false' }} }" class="rounded-div border border-border bg-card">
    <button
        type="button"
        @click="open = !open"
        class="flex w-full items-center justify-between p-4 text-left text-foreground font-medium cursor-pointer"
    >
        <span>{{ $title }}</span>
        <svg
            class="h-5 w-5 text-muted-foreground transition-transform duration-200"
            :class="{ 'rotate-180': open }"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="border-t border-border p-4 text-foreground"
    >
        {{ $slot }}
    </div>
</div>
