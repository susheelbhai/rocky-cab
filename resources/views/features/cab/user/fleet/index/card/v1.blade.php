{{-- Fleet card v1 — vertical image + details card. Expects $vehicle --}}
<a href="{{ $vehicle['url'] }}" class="group block cursor-pointer">
    <div class="flex h-full flex-col overflow-hidden rounded-div bg-card ring-1 ring-border transition-all hover:-translate-y-1 hover:shadow-lg hover:ring-primary/30">
        <div class="h-44 overflow-hidden bg-muted">
            <img src="{{ $vehicle['display_img'] }}" alt="{{ $vehicle['name'] }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        </div>
        <div class="flex flex-1 flex-col p-5">
            <span class="mb-2 text-[11px] font-bold uppercase tracking-widest text-primary">{{ $vehicle['category_label'] }}</span>
            <h3 class="text-lg font-bold transition-colors group-hover:text-primary">{{ $vehicle['name'] }}</h3>
            <div class="mt-2 flex items-center gap-3 text-sm text-muted-foreground">
                <span>{{ $vehicle['seats'] }} seats</span>
                @if ($vehicle['has_ac'])
                    <span>AC</span>
                @endif
            </div>
            <div class="mt-3 font-semibold text-foreground">{{ $vehicle['rate_per_km_formatted'] }}</div>
        </div>
    </div>
</a>
