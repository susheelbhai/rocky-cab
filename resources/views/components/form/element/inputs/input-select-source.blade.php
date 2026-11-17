{{-- input-select-source.tsx (Blade twin) --}}
@php
    // The `options` prop may be either:
    //   (a) a flat list: [ ['label'=>..,'value'=>..], ... ]
    //   (b) an InputSelectSource config: [ 'options'=>[...], 'searchUrl'=>.., 'value'=>.., 'selectedOption'=>[...] ]
    // Mirrors React InputSelectSource: searchUrl → async typeahead; otherwise sync <select>.
    // Blade render() casts associative arrays to ArrayObject — normalise before detection.
    $rawOptions = $options ?? [];
    if ($rawOptions instanceof \Illuminate\Contracts\Support\Arrayable) {
        $rawOptions = $rawOptions->toArray();
    } elseif ($rawOptions instanceof \ArrayObject) {
        $rawOptions = $rawOptions->getArrayCopy();
    } elseif ($rawOptions instanceof \Traversable) {
        $rawOptions = iterator_to_array($rawOptions);
    }

    $isConfig = is_array($rawOptions) && (
        array_key_exists('options', $rawOptions)
        || array_key_exists('searchUrl', $rawOptions)
        || array_key_exists('selectedOption', $rawOptions)
    );

    $normalizedOptions = [];
    $selectedOption = null;
    $resolvedValue = old($name, $value);
    $searchUrl = '';

    if ($isConfig) {
        $normalizedOptions = is_array($rawOptions['options'] ?? null) ? array_values($rawOptions['options']) : [];
        $selectedOption = $rawOptions['selectedOption'] ?? null;
        $searchUrl = filled($rawOptions['searchUrl'] ?? null) ? (string) $rawOptions['searchUrl'] : '';
        if ($resolvedValue === null || $resolvedValue === '') {
            $resolvedValue = $rawOptions['value'] ?? $resolvedValue;
        }
    } elseif (is_iterable($rawOptions)) {
        foreach ($rawOptions as $opt) {
            if ($opt !== null) {
                $normalizedOptions[] = $opt;
            }
        }
    }

    // Sync / edit: surface the currently-selected option when the full list is not inline.
    if (empty($normalizedOptions) && is_array($selectedOption) && $selectedOption !== []) {
        $normalizedOptions[] = $selectedOption;
    }

    $selectedLabel = '';
    if (is_array($selectedOption) && $selectedOption !== []) {
        $selectedLabel = (string) ($selectedOption['label'] ?? $selectedOption['title'] ?? $selectedOption['name'] ?? '');
    }

    $normalizedSources = [];
    foreach (($sources ?? []) as $src) {
        if ($src !== null) {
            $normalizedSources[] = $src;
        }
    }

    $useAsync = $searchUrl !== '';
@endphp

<div class="mb-4 space-y-1">
    <label for="{{ $name }}" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    @include($__formTheme . '.inputs.partials.help-tooltip')

    @if ($useAsync)
        <div
            x-data="{
                open: false,
                search: @js($selectedLabel),
                options: [],
                loading: false,
                selected: @js((string) ($resolvedValue ?? '')),
                selectedLabel: @js($selectedLabel),
                url: @js($searchUrl),
                minLength: 2,
                debounceTimer: null,
                optVal(o) { return (o === null || o === undefined) ? '' : (o.id ?? o.value ?? o); },
                optLabel(o) { return (o === null || o === undefined) ? '' : (o.label ?? o.title ?? o.name ?? o); },
                fetchOptions() {
                    const term = this.search.trim();
                    if (term.length < this.minLength) {
                        this.options = [];
                        return;
                    }
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => {
                        this.loading = true;
                        const endpoint = new URL(this.url, window.location.origin);
                        endpoint.searchParams.set('q', term);
                        fetch(endpoint.toString(), {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        })
                            .then(res => res.json())
                            .then(data => {
                                this.options = Array.isArray(data.results) ? data.results : [];
                                this.loading = false;
                                this.open = true;
                            })
                            .catch(() => {
                                this.loading = false;
                                this.options = [];
                            });
                    }, 300);
                },
                notify() {
                    this.$dispatch('input-select-source-changed', {
                        name: @js($name),
                        value: String(this.selected ?? ''),
                    });
                },
                selectOption(option) {
                    this.selected = String(this.optVal(option));
                    this.selectedLabel = String(this.optLabel(option));
                    this.search = this.selectedLabel;
                    this.open = false;
                    this.notify();
                },
                clear() {
                    this.selected = '';
                    this.selectedLabel = '';
                    this.search = '';
                    this.options = [];
                    this.open = false;
                    this.notify();
                }
            }"
            class="relative"
            data-select-source-async="1"
            data-search-url="{{ $searchUrl }}"
        >
            <input type="hidden" name="{{ $name }}" :value="selected" {{ $required }}>
            <div class="relative">
                <input
                    id="{{ $name }}"
                    type="text"
                    x-model="search"
                    @input="selected = ''; selectedLabel = ''; notify(); fetchOptions()"
                    @focus="if (search.trim().length >= minLength) open = true"
                    @click.away="open = false"
                    placeholder="{{ $placeholder ?: 'Type to search…' }}"
                    class="{{ $inputBase }} pr-8 cursor-pointer"
                    autocomplete="off"
                    {{ $attributes ?? '' }}
                >
                <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                    <template x-if="loading">
                        <svg class="h-4 w-4 animate-spin text-muted-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </template>
                    <template x-if="!loading && selected">
                        <button type="button" @click="clear()" class="cursor-pointer text-muted-foreground hover:text-foreground" aria-label="Clear selection">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </template>
                </div>
            </div>
            <div
                x-show="open && (options.length > 0 || (search.trim().length >= minLength && !loading))"
                x-transition
                x-cloak
                class="absolute z-50 mt-1 w-full rounded-div border border-border bg-card shadow-lg"
            >
                <ul class="max-h-60 overflow-auto py-1">
                    <template x-if="!loading && options.length === 0">
                        <li class="px-3 py-2 text-sm text-muted-foreground">No results found</li>
                    </template>
                    <template x-for="(option, index) in options" :key="index">
                        <li
                            @click="selectOption(option)"
                            class="cursor-pointer px-3 py-2 text-sm text-foreground hover:bg-accent hover:text-accent-foreground"
                            x-text="optLabel(option)"
                        ></li>
                    </template>
                </ul>
            </div>
        </div>
    @else
        <div
            x-data="{
                source: '{{ old($name . '_source', $sourceValue ?? '') }}',
                selected: @js((string) ($resolvedValue ?? '')),
                sources: @js(array_values($normalizedSources)),
                allOptions: @js(array_values($normalizedOptions)),
                optVal(o) { return (o === null || o === undefined) ? '' : (o.id ?? o.value ?? o); },
                optLabel(o) { return (o === null || o === undefined) ? '' : (o.title ?? o.name ?? o.label ?? o); },
                get filteredOptions() {
                    if (!this.source) return this.allOptions;
                    return this.allOptions.filter(opt => {
                        if (opt === null || opt === undefined) return false;
                        const optSource = opt.source ?? opt.category ?? opt.type ?? '';
                        return String(optSource) === String(this.source);
                    });
                },
                notify() {
                    this.$dispatch('input-select-source-changed', {
                        name: @js($name),
                        value: String(this.selected ?? ''),
                    });
                }
            }"
            data-select-source-sync="1"
        >
            {{-- Source Filter Dropdown (only when sources are provided) --}}
            @if (! empty($normalizedSources))
                <div class="mb-2">
                    <select x-model="source" @change="selected = ''; notify()" class="{{ $selectBase }} cursor-pointer">
                        <option value="">All sources</option>
                        <template x-for="(src, index) in sources" :key="index">
                            <option :value="optVal(src)" x-text="optLabel(src)"></option>
                        </template>
                    </select>
                </div>
            @endif

            {{-- Value Dropdown --}}
            <select
                id="{{ $name }}"
                name="{{ $name }}"
                x-model="selected"
                @change="notify()"
                class="{{ $selectBase }} cursor-pointer"
                {{ $required }}
                {{ $attributes ?? '' }}
            >
                <option value="">{{ $placeholder ?? 'Select an option' }}</option>
                <template x-for="(option, index) in filteredOptions" :key="index">
                    <option
                        :value="optVal(option)"
                        x-text="optLabel(option)"
                        :selected="String(optVal(option)) === String(selected)"
                    ></option>
                </template>
            </select>

            @if (!empty($sourceName))
                <input type="hidden" name="{{ $sourceName }}" :value="source">
            @endif
        </div>
    @endif

    @include($__formTheme . '.inputs.partials.field-error')
</div>
