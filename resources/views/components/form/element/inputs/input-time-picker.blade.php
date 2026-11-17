{{-- input-time-picker.tsx: clock button + hour/minute/period popover; stores HH:MM 24h --}}
@php
    $__tpSafe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
    $__tpInitial = (string) old($name, $value ?? '');
    $__tpFormat = in_array($timeFormat ?? '12', ['12', '24'], true) ? ($timeFormat ?? '12') : '12';
    $__tpPlaceholder = $placeholder ?: 'Select time';
@endphp
<div class="mb-4 space-y-1">
    @if ($label)
        <label for="{{ $__tpSafe }}_trigger" class="{{ $labelClass }} inline-flex flex-wrap items-center gap-2">
            <span>{{ $label }}</span>
            @include($__formTheme . '.inputs.partials.help-tooltip')
        </label>
    @else
        @include($__formTheme . '.inputs.partials.help-tooltip')
    @endif
    <div
        class="relative"
        x-data="inputTimePicker({{ \Illuminate\Support\Js::from(['value' => $__tpInitial, 'timeFormat' => $__tpFormat, 'placeholder' => $__tpPlaceholder]) }})"
        @keydown.escape.window="open = false; hourOpen = false; minuteOpen = false; periodOpen = false"
        @click.away="open = false; hourOpen = false; minuteOpen = false; periodOpen = false"
    >
        <input type="hidden" name="{{ $name }}" :value="value">
        <button
            type="button"
            id="{{ $__tpSafe }}_trigger"
            @click="open = !open"
            class="{{ $inputBase }} cursor-pointer items-center justify-start text-left font-normal"
            :class="!value && 'text-muted-foreground'"
            {{ $attributes }}
        >
            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span x-text="shownTime()"></span>
            </span>
        </button>
        <div x-show="open" x-cloak x-transition class="absolute left-0 z-50 mt-1 rounded-div border border-border bg-background p-4 shadow-lg">
            <div class="flex items-center justify-center gap-2">
                <div class="relative">
                    <button type="button" @click="hourOpen = !hourOpen; minuteOpen = false; periodOpen = false" class="flex min-w-[40px] cursor-pointer items-center justify-center gap-1 border-none bg-transparent p-0 text-sm font-medium outline-none hover:text-primary">
                        <span x-text="pad(currentHour())"></span>
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="hourOpen" x-cloak class="absolute top-1/2 left-1/2 z-50 max-h-[200px] min-w-[80px] -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-div border border-border bg-background py-3 shadow-lg">
                        <div class="scrollbar-hide max-h-[176px] overflow-y-auto">
                            <template x-for="h in hourOptions" :key="h">
                                <button type="button" @click="setHour(h)" class="time-dropdown-item w-full cursor-pointer border-none px-3 py-1.5 text-center text-sm outline-none" :class="h === currentHour() && 'selected-item bg-primary text-primary-foreground'" x-text="pad(h)"></button>
                            </template>
                        </div>
                    </div>
                </div>
                <span class="text-2xl font-bold">:</span>
                <div class="relative">
                    <button type="button" @click="minuteOpen = !minuteOpen; hourOpen = false; periodOpen = false" class="flex min-w-[40px] cursor-pointer items-center justify-center gap-1 border-none bg-transparent p-0 text-sm font-medium outline-none hover:text-primary">
                        <span x-text="pad(currentMinute())"></span>
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="minuteOpen" x-cloak class="absolute top-1/2 left-1/2 z-50 max-h-[200px] min-w-[80px] -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-div border border-border bg-background py-3 shadow-lg">
                        <div class="scrollbar-hide max-h-[176px] overflow-y-auto">
                            <template x-for="m in minuteOptions" :key="m">
                                <button type="button" @click="setMinute(m)" class="time-dropdown-item w-full cursor-pointer border-none px-3 py-1.5 text-center text-sm outline-none" :class="m === currentMinute() && 'selected-item bg-primary text-primary-foreground'" x-text="pad(m)"></button>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="relative" x-show="timeFormat === '12'">
                    <button type="button" @click="periodOpen = !periodOpen; hourOpen = false; minuteOpen = false" class="flex min-w-[40px] cursor-pointer items-center justify-center gap-1 border-none bg-transparent p-0 text-sm font-medium outline-none hover:text-primary">
                        <span x-text="currentPeriod()"></span>
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="periodOpen" x-cloak class="absolute top-1/2 left-1/2 z-50 min-w-[80px] -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-div border border-border bg-background py-3 shadow-lg">
                        <button type="button" @click="setPeriod('AM')" class="time-dropdown-item w-full cursor-pointer border-none px-3 py-1.5 text-center text-sm outline-none" :class="currentPeriod() === 'AM' && 'selected-item bg-primary text-primary-foreground'">AM</button>
                        <button type="button" @click="setPeriod('PM')" class="time-dropdown-item w-full cursor-pointer border-none px-3 py-1.5 text-center text-sm outline-none" :class="currentPeriod() === 'PM' && 'selected-item bg-primary text-primary-foreground'">PM</button>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <input
                    type="text"
                    :value="value"
                    @input="onTimeInput($event)"
                    placeholder="HH:MM"
                    maxlength="5"
                    class="{{ $inputBase }} text-center"
                >
            </div>
        </div>
        @include($__formTheme . '.inputs.partials.field-error')
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
