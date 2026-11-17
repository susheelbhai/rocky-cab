{{-- input-color.tsx --}}
<div class="mb-4 space-y-1" x-data="{
    color: @js(old($name, $value)),
    normalizeHash(v) { const s = (v ?? '').replace(/#/g, ''); return s === '' ? (v === '' ? '' : '#') : '#' + s; },
}">
    <label for="{{ $name }}" class="{{ $labelClass }}">{{ $label }}{!! $requiredMark !!}</label>
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div class="flex items-center gap-3">
        <input
            type="color"
            class="h-9 w-12 shrink-0 cursor-pointer rounded-input border border-input-border bg-input-bg p-1"
            :value="/^#([0-9a-fA-F]{6})$/.test(color) ? color : '#000000'"
            @input="color = $event.target.value"
            aria-label="{{ $label }} color picker"
        />
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="text"
            class="{{ $inputBase }}"
            :value="color"
            @input="color = normalizeHash($event.target.value)"
            placeholder="#rrggbb"
            {{ $required }}
            {{ $attributes }}
        />
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
