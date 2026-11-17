{{-- Fleet detail gallery v1 — main image with thumbnail strip. Expects $images, $data --}}
@if (! empty($images))
    <div x-data="{ active: 0, images: @js($images) }">
        <div class="aspect-video overflow-hidden rounded-div bg-muted">
            <img :src="images[active]" alt="{{ $data['name'] }}" class="h-full w-full object-cover">
        </div>
        @if (count($images) > 1)
            <div class="mt-3 grid grid-cols-4 gap-3">
                @foreach ($images as $index => $src)
                    <button type="button" @click="active = {{ $index }}" :class="active === {{ $index }} ? 'border-primary' : 'border-border'" class="cursor-pointer overflow-hidden rounded-div border-2">
                        <img src="{{ $src }}" alt="{{ $data['name'] }} {{ $index + 1 }}" class="aspect-video h-full w-full object-cover">
                    </button>
                @endforeach
            </div>
        @endif
    </div>
@endif
