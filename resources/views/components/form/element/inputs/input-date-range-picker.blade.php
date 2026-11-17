{{-- input-date-range-picker.tsx: button + range calendar popover; fields {{ $name }}_from / {{ $name }}_to --}}
@php
    $fromVal = (string) old($name . '_from', is_array($value) ? ($value['from'] ?? '') : '');
    $toVal = (string) old($name . '_to', is_array($value) ? ($value['to'] ?? '') : '');
    $rangePlaceholder = $placeholder ?: 'Select date range';
@endphp
<div class="mb-4 space-y-1">
    @if ($label)
        <span class="{{ $labelClass }} block">{{ $label }}</span>
    @endif
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div
        class="relative"
        x-data="inputDateRangePicker({{ \Illuminate\Support\Js::from(['from' => $fromVal, 'to' => $toVal, 'placeholder' => $rangePlaceholder]) }})"
        @keydown.escape.window="open = false"
        @click.away="open = false"
    >
        <input type="hidden" name="{{ $name }}_from" :value="from">
        <input type="hidden" name="{{ $name }}_to" :value="to">
        <button
            type="button"
            @click="toggle()"
            class="{{ $inputBase }} cursor-pointer items-center justify-start text-left font-normal"
            :class="!from && 'text-muted-foreground'"
            {{ $attributes }}
        >
            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span x-text="displayValue()"></span>
            </span>
        </button>
        <div x-show="open" x-cloak x-transition class="absolute left-0 z-50 mt-1 shadow-lg">
            @include($__formTheme . '.inputs.partials.calendar-grid')
        </div>
        @error($name . '_from')
            <span class="block text-sm text-destructive">{{ $message }}</span>
        @enderror
        @error($name . '_to')
            <span class="block text-sm text-destructive">{{ $message }}</span>
        @enderror
        @error($name)
            <span class="block text-sm text-destructive">{{ $message }}</span>
        @enderror
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
