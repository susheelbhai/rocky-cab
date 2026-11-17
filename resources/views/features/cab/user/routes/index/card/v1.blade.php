{{-- Cab Route Card v1 — bordered card with distance, duration and starting fare. Expects $cabRoute --}}
<a href="{{ $cabRoute['url'] }}" class="group block cursor-pointer rounded-div border border-border bg-card p-6 text-card-foreground transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
    <h3 class="text-lg font-bold group-hover:text-primary">{{ $cabRoute['title'] }}</h3>
    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted-foreground">
        <span>{{ $cabRoute['distance_label'] }}</span>
        <span>{{ $cabRoute['duration_label'] }}</span>
    </div>
    <div class="mt-4 text-sm text-muted-foreground">
        Starting from <span class="font-semibold text-primary">{{ $cabRoute['starting_fare_formatted'] }}</span>
    </div>
</a>
