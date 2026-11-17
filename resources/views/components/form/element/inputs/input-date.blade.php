{{-- input-date.tsx: native date / datetime-local with showPicker on icon click --}}
<div
    class="mb-4 space-y-1"
    x-data="nativeDateInput()"
>
    <div class="relative w-full" @mousedown="onMouseDown($event)">
        <label for="{{ $name }}" class="{{ $labelClass }}">{{ $label }}</label>
        @include($__formTheme . '.inputs.partials.help-tooltip')
        <input
            id="{{ $name }}"
            x-ref="nativeInput"
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            class="{{ $inputBase }} cursor-pointer"
            {{ $required }}
            {{ $attributes }}
            @change="onChange()"
            @blur="onBlur()"
        >
        @include($__formTheme . '.inputs.partials.field-error')
    </div>
</div>
@include($__formTheme . '.inputs.partials.alpine-datetime-pickers')
