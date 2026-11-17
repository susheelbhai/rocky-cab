@props([
    'href' => '#',
    'text' => 'Add New',
    'class' => 'mt-4',
])

<div class="{{ $class }}">
    <a
        href="{{ $href }}"
        class="inline-flex cursor-pointer items-center gap-3 rounded-button bg-primary/80 px-3 py-1 text-sm text-primary-foreground transition-colors hover:bg-primary"
    >
        {{-- Plus icon (inline SVG - Lucide "Plus") --}}
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>

        {{-- Vertical divider --}}
        <div class="self-stretch border-l border-white"></div>

        <span>{{ $text }}</span>
    </a>
</div>
