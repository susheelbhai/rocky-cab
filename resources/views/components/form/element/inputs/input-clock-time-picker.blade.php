{{-- input-clock-time-picker.tsx: analog clock popover; stores HH:MM 24h --}}
@php
    $__cpInitial = (string) old($name, $value ?? '');
    $__cpPlaceholder = $placeholder ?: 'Select time';
@endphp
<div class="mb-4 space-y-1">
    @if ($label)
        <div class="mb-1 flex flex-wrap items-center gap-2">
            <span class="{{ $labelClass }}">{{ $label }}</span>
            @include($__formTheme . '.inputs.partials.help-tooltip')
        </div>
    @endif
    <div
        class="relative"
        x-data="inputClockTimePicker({{ \Illuminate\Support\Js::from($__cpInitial) }})"
        @keydown.escape.window="open = false"
        @click.away="open = false"
    >
        <div class="relative w-full">
            <input
                type="text"
                name="{{ $name }}"
                :value="value"
                placeholder="{{ $__cpPlaceholder }}"
                class="{{ $inputBase }} pr-10"
                {{ $required }}
                {{ $attributes }}
                @focus="open = true; hour = null"
                @click="open = true; hour = null"
            >
            <button
                type="button"
                tabindex="-1"
                @click="toggle()"
                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3"
                aria-label="Open clock"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </button>
        </div>
        <div
            x-show="open"
            x-cloak
            x-transition
            class="absolute left-0 z-50 mt-2 w-[260px] rounded-div border border-border bg-background p-4 shadow-lg"
        >
            <div class="blade-clock-face">
                <svg class="pointer-events-none absolute -top-[5px] -left-[5px] z-0" width="220" height="220" aria-hidden="true">
                    <circle cx="110" cy="110" r="107" fill="none" stroke="var(--muted-foreground)" stroke-width="3"></circle>
                </svg>
                <svg
                    class="absolute top-0 left-0 z-30"
                    width="210"
                    height="210"
                    style="pointer-events: none"
                    x-show="hourHand().show"
                    x-cloak
                >
                    <line
                        x1="105"
                        y1="105"
                        :x2="hourHand().x2"
                        :y2="hourHand().y2"
                        stroke="transparent"
                        stroke-width="16"
                        style="pointer-events: stroke; cursor: pointer"
                        @click.stop="selectHourMode()"
                    ></line>
                    <line
                        x1="105"
                        y1="105"
                        :x2="hourHand().x2"
                        :y2="hourHand().y2"
                        :stroke="hour !== null ? 'var(--muted-foreground)' : 'var(--primary)'"
                        stroke-width="3"
                        style="pointer-events: none"
                    ></line>
                </svg>
                <svg
                    class="absolute top-0 left-0 z-30"
                    width="210"
                    height="210"
                    style="pointer-events: none"
                    x-show="minuteHand().show"
                    x-cloak
                >
                    <line
                        x1="105"
                        y1="105"
                        :x2="minuteHand().x2"
                        :y2="minuteHand().y2"
                        stroke="transparent"
                        stroke-width="16"
                        style="pointer-events: stroke; cursor: pointer"
                        @click.stop="selectMinuteMode()"
                    ></line>
                    <line
                        x1="105"
                        y1="105"
                        :x2="minuteHand().x2"
                        :y2="minuteHand().y2"
                        :stroke="hour === null ? 'var(--muted-foreground)' : 'var(--primary)'"
                        stroke-width="3"
                        style="pointer-events: none"
                    ></line>
                </svg>

                <div class="absolute inset-0" x-show="hour === null">
                    <template x-for="h in 12" :key="'h-'+h">
                        <button
                            type="button"
                            class="blade-clock-hour z-10 h-8 w-8 cursor-pointer border border-border bg-muted text-sm text-foreground hover:bg-accent"
                            :style="hourStyle(h)"
                            @click="selectClockHour(h)"
                            x-text="h"
                        ></button>
                    </template>
                    <div class="absolute top-[105px] left-[105px] h-4 w-4 -translate-x-1/2 -translate-y-1/2">
                        <div class="h-4 w-4 bg-primary" style="border-radius: 50%"></div>
                    </div>
                </div>

                <div class="absolute inset-0" x-show="hour !== null" x-cloak>
                    <template x-for="m in minuteMarks" :key="'m-'+m">
                        <button
                            type="button"
                            class="blade-clock-minute h-6 w-6 cursor-pointer border border-border text-[0.7rem] text-foreground"
                            :class="m % 5 === 0 ? 'z-10 bg-transparent opacity-100' : 'z-0 opacity-20'"
                            :style="minuteStyle(m)"
                            :aria-label="pad(m)"
                            @click="selectClockMinute(m)"
                            x-text="m % 5 === 0 ? pad(m) : ''"
                        ></button>
                    </template>
                    <div class="absolute top-[105px] left-[105px] h-4 w-4 -translate-x-1/2 -translate-y-1/2">
                        <div class="h-4 w-4 bg-primary" style="border-radius: 50%"></div>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-center gap-2">
                <button
                    type="button"
                    class="cursor-pointer rounded-button border border-border px-2 py-0.5 text-xs"
                    :class="ampm === 'AM' ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground'"
                    @click="ampm = 'AM'; commitClock(false)"
                >AM</button>
                <button
                    type="button"
                    class="cursor-pointer rounded-button border border-border px-2 py-0.5 text-xs"
                    :class="ampm === 'PM' ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground'"
                    @click="ampm = 'PM'; commitClock(false)"
                >PM</button>
                <button
                    type="button"
                    class="cursor-pointer rounded-button bg-primary px-3 py-1 text-xs text-primary-foreground disabled:cursor-not-allowed disabled:bg-muted disabled:text-muted-foreground"
                    :disabled="hour === null || minute === null"
                    @click="commitClock(true)"
                >Done</button>
            </div>
            <span class="mt-2 block text-center text-base font-semibold text-primary" x-show="value" x-text="value"></span>
        </div>
        @include($__formTheme . '.inputs.partials.field-error')
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
