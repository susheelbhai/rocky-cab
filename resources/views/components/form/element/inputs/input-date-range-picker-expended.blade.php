{{-- input-date-range-picker-expended.tsx: always-visible range calendar; fields {{ $name }}_from / {{ $name }}_to --}}
@php
    $fromVal = (string) old($name . '_from', is_array($value) ? ($value['from'] ?? '') : '');
    $toVal = (string) old($name . '_to', is_array($value) ? ($value['to'] ?? '') : '');
@endphp
<div class="mb-4 space-y-1">
    @if ($label)
        <div class="mb-1 flex flex-wrap items-center gap-2">
            <span class="{{ $labelClass }}">{{ $label }}</span>
            @include($__formTheme . '.inputs.partials.help-tooltip')
        </div>
    @endif
    <div
        x-data="inputDateRangeExpended({{ \Illuminate\Support\Js::from(['from' => $fromVal, 'to' => $toVal]) }})"
    >
        <input type="hidden" name="{{ $name }}_from" :value="from">
        <input type="hidden" name="{{ $name }}_to" :value="to">
        <div class="mb-3 flex items-center gap-4">
            <div class="flex-1">
                <span class="block text-xs text-muted-foreground">Start Date</span>
                <span class="mt-1 block rounded-div border border-border bg-background px-3 py-2 text-sm text-foreground" x-text="from || 'Select start'"></span>
            </div>
            <span class="text-muted-foreground">→</span>
            <div class="flex-1">
                <span class="block text-xs text-muted-foreground">End Date</span>
                <span class="mt-1 block rounded-div border border-border bg-background px-3 py-2 text-sm text-foreground" x-text="to || 'Select end'"></span>
            </div>
        </div>
        @include($__formTheme . '.inputs.partials.calendar-grid')
        @include($__formTheme . '.inputs.partials.field-error')
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
