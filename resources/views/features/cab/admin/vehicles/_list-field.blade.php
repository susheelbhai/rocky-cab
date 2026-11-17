{{-- Alpine repeater submitting name[] values (arrays required by VehicleRequest) --}}
@php
    $__items = array_values(array_map('strval', (array) old($name, $items ?? [])));
@endphp
<div class="col-span-12" x-data="{ items: @js($__items) }">
    <div class="mb-4 space-y-2">
        <label class="text-sm leading-none font-medium select-none">{{ $label }}</label>
        <template x-for="(item, index) in items" :key="index">
            <div class="flex gap-2">
                <input type="text" name="{{ $name }}[]" x-model="items[index]" maxlength="255"
                    class="flex h-9 w-full min-w-0 rounded-input border border-input-border bg-input-bg px-3 py-1 text-sm text-input-text outline-none focus-visible:border-secondary">
                <button type="button" @click="items.splice(index, 1)"
                    class="cursor-pointer rounded-button bg-destructive px-3 text-sm text-destructive-foreground hover:bg-destructive/90">Remove</button>
            </div>
        </template>
        <button type="button" @click="items.push('')"
            class="cursor-pointer rounded-button bg-secondary px-3 py-1.5 text-sm text-secondary-foreground hover:bg-secondary/90">Add</button>
    </div>
</div>
