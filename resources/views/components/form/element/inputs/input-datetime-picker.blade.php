{{-- input-datetime-picker.tsx: date picker + time picker; one YYYY-MM-DDTHH:MM value --}}
@php
    $__dtRaw = (string) old($name, $value ?? '');
    $__dtParts = explode('T', $__dtRaw, 2);
    $__dtDate = $__dtParts[0] ?? '';
    $__dtTime = $__dtParts[1] ?? '';
    $__dtFormat = in_array($timeFormat ?? '12', ['12', '24'], true) ? ($timeFormat ?? '12') : '12';
    $__dtSafe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
@endphp
<div class="mb-4 space-y-1">
    @if ($label)
        <div class="mb-1 flex flex-wrap items-center gap-2">
            <span class="{{ $labelClass }}">{{ $label }}</span>
            @include($__formTheme . '.inputs.partials.help-tooltip')
        </div>
    @endif
    <div
        class="flex flex-wrap gap-2"
        x-data="inputDateTimePicker({{ \Illuminate\Support\Js::from(['date' => $__dtDate, 'time' => $__dtTime, 'timeFormat' => $__dtFormat, 'placeholder' => 'Select time']) }})"
        @keydown.escape.window="dateOpen = false; timeOpen = false"
    >
        <input type="hidden" name="{{ $name }}" :value="combined()">
        <div class="relative min-w-[12rem] flex-1" @click.away="dateOpen = false">
            <input
                id="{{ $__dtSafe }}_date"
                type="text"
                :value="date"
                @input="onInput($event)"
                @keydown="onDateKeydown($event)"
                placeholder="YYYY-MM-DD"
                maxlength="10"
                autocomplete="off"
                class="{{ $inputDatePickerClass }}"
            >
            <button
                type="button"
                tabindex="-1"
                @click="toggleDate()"
                class="absolute top-0 right-0 flex h-9 cursor-pointer items-center px-3 hover:bg-transparent"
                aria-label="Open calendar"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </button>
            <div x-show="dateOpen" x-cloak x-transition class="absolute right-0 z-50 mt-1 shadow-lg">
                @include($__formTheme . '.inputs.partials.calendar-grid')
            </div>
        </div>
        <div class="relative min-w-[12rem] flex-1" @click.away="timeOpen = false; hourOpen = false; minuteOpen = false; periodOpen = false">
            <button
                type="button"
                @click="timeOpen = !timeOpen; dateOpen = false"
                class="{{ $inputBase }} cursor-pointer items-center justify-start text-left font-normal"
                :class="!time && 'text-muted-foreground'"
            >
                <span class="inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-text="shownTime()"></span>
                </span>
            </button>
            <div x-show="timeOpen" x-cloak x-transition class="absolute left-0 z-50 mt-1 rounded-div border border-border bg-background p-4 shadow-lg">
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
            </div>
        </div>
        @include($__formTheme . '.inputs.partials.field-error')
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
