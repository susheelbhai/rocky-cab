@props(['name' => 'search', 'value' => null, 'placeholder' => 'Search...', 'action' => null])
@php
    $value = $value ?? request($name, '');
    $action = $action ?? request()->url();
@endphp

<form action="{{ $action }}" method="GET" x-data="{ query: '{{ $value }}', timeout: null }">
    <div class="relative">
        <input
            type="text"
            name="{{ $name }}"
            x-model="query"
            @input="clearTimeout(timeout); timeout = setTimeout(() => $el.closest('form').submit(), 300)"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            class="w-full rounded-div border border-border bg-input-bg px-3 py-2 pr-10 text-sm text-input-text placeholder:text-muted-foreground"
        >
        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer text-muted-foreground hover:text-foreground">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
        </button>
    </div>
</form>
