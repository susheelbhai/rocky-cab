{{-- input-date-picker.tsx: text YYYY-MM-DD + calendar popover --}}
@php
    $__dpSafe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
    $__dpInitial = (string) old($name, $value ?? '');
@endphp
<div class="mb-4 space-y-1">
    <div
        class="relative w-full"
        x-data="inputDatePicker({{ \Illuminate\Support\Js::from($__dpInitial) }})"
        @keydown.escape.window="open = false"
    >
        <label for="{{ $__dpSafe }}_visible" class="{{ $labelClass }}">{{ $label }}</label>
        @include($__formTheme . '.inputs.partials.help-tooltip')
        <div class="relative" @click.away="open = false">
            <input
                id="{{ $__dpSafe }}_visible"
                name="{{ $name }}"
                type="text"
                :value="value"
                @input="onInput($event)"
                @keydown="onDateKeydown($event)"
                placeholder="{{ $placeholder ?: 'YYYY-MM-DD' }}"
                maxlength="10"
                autocomplete="off"
                class="{{ $inputDatePickerClass }}"
                {{ $required }}
                {{ $attributes }}
            >
            <button
                type="button"
                tabindex="-1"
                @click="toggle()"
                class="absolute top-0 right-0 flex h-9 cursor-pointer items-center px-3 hover:bg-transparent"
                aria-label="Open calendar"
                :aria-expanded="open"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </button>
            <div x-show="open" x-cloak x-transition class="absolute right-0 z-50 mt-1 shadow-lg">
                @include($__formTheme . '.inputs.partials.calendar-grid')
            </div>
        </div>
        @include($__formTheme . '.inputs.partials.field-error')
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
