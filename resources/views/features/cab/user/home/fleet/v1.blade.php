{{-- Cab home / fleet — v1: responsive grid of featured vehicle cards linking to vehicle detail. Expects $data = list of vehicles --}}
<section class="bg-background2 py-12">
    <x-container>
        <h2 class="mb-6 text-2xl font-semibold text-foreground">Our Fleet</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($data as $vehicle)
                <a href="{{ route('cab.fleet.show', $vehicle['slug']) }}" class="block cursor-pointer overflow-hidden rounded-div border border-border bg-card text-card-foreground transition-colors hover:border-primary">
                    <img src="{{ $vehicle['display_img'] }}" alt="{{ $vehicle['name'] }}" class="aspect-video w-full object-cover">
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-foreground">{{ $vehicle['name'] }}</h3>
                        <div class="mt-1 flex gap-3 text-sm text-muted-foreground">
                            @if (! empty($vehicle['category']))
                                <span>{{ $vehicle['category'] }}</span>
                            @endif
                            @if (isset($vehicle['seats']))
                                <span>{{ $vehicle['seats'] }} seats</span>
                            @endif
                        </div>
                        @if (! empty($vehicle['rate_per_km_formatted']))
                            <div class="mt-3 text-sm text-muted-foreground">
                                <span class="text-lg font-semibold text-primary">{{ $vehicle['rate_per_km_formatted'] }}</span> / km
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </x-container>
</section>
