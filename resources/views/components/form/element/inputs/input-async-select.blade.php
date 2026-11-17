{{-- input-async-select.tsx --}}
<div class="mb-4 space-y-1">
    <label for="{{ $name }}" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div
        x-data="{
            open: false,
            search: '',
            options: [],
            loading: false,
            selected: '{{ old($name, $value) }}',
            selectedLabel: '',
            url: '{{ $url ?? ($source ?? '') }}',
            debounceTimer: null,
            init() {
                if (this.selected) {
                    this.selectedLabel = this.selected;
                }
            },
            fetchOptions() {
                if (this.search.length < 2) {
                    this.options = [];
                    return;
                }
                clearTimeout(this.debounceTimer);
                this.debounceTimer = setTimeout(() => {
                    this.loading = true;
                    fetch(this.url + '?search=' + encodeURIComponent(this.search), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.options = Array.isArray(data) ? data : (data.data || []);
                        this.loading = false;
                        this.open = true;
                    })
                    .catch(() => {
                        this.loading = false;
                        this.options = [];
                    });
                }, 300);
            },
            selectOption(option) {
                this.selected = option.id ?? option.value ?? option;
                this.selectedLabel = option.title ?? option.name ?? option.label ?? option;
                this.search = this.selectedLabel;
                this.open = false;
            },
            clear() {
                this.selected = '';
                this.selectedLabel = '';
                this.search = '';
                this.options = [];
            }
        }"
        class="relative"
    >
        <input type="hidden" name="{{ $name }}" :value="selected">
        <div class="relative">
            <input
                type="text"
                x-model="search"
                @input="fetchOptions()"
                @focus="if (search.length >= 2) open = true"
                @click.away="open = false"
                placeholder="{{ $placeholder ?: 'Type to search...' }}"
                class="{{ $inputBase }} pr-8"
                {{ $required }}
                {{ $attributes }}
                autocomplete="off"
            >
            <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                <template x-if="loading">
                    <svg class="h-4 w-4 animate-spin text-muted-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </template>
                <template x-if="!loading && selected">
                    <button type="button" @click="clear()" class="cursor-pointer text-muted-foreground hover:text-foreground">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </template>
            </div>
        </div>
        <div
            x-show="open && options.length > 0"
            x-transition
            x-cloak
            class="absolute z-50 mt-1 w-full rounded-div border border-border bg-card shadow-lg"
        >
            <ul class="max-h-60 overflow-auto py-1">
                <template x-for="(option, index) in options" :key="index">
                    <li
                        @click="selectOption(option)"
                        class="cursor-pointer px-3 py-2 text-sm text-foreground hover:bg-accent hover:text-accent-foreground"
                        x-text="option.title ?? option.name ?? option.label ?? option"
                    ></li>
                </template>
            </ul>
        </div>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
