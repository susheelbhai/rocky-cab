{{-- Cab home / popular_routes — v1: responsive grid of featured route cards linking to route detail. Expects $data = list of routes --}}
<section class="py-12">
    <x-container>
        <h2 class="mb-6 text-2xl font-semibold text-foreground">Popular Routes</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($data as $item)
                <a href="{{ route('cab.routes.show', $item['slug']) }}" class="block cursor-pointer rounded-div border border-border bg-card p-5 text-card-foreground transition-colors hover:border-primary">
                    <h3 class="text-lg font-semibold text-foreground">{{ $item['title'] }}</h3>
                    <div class="mt-2 flex gap-3 text-sm text-muted-foreground">
                        @if (! empty($item['distance_label']))
                            <span>{{ $item['distance_label'] }}</span>
                        @endif
                        @if (! empty($item['duration_label']))
                            <span>{{ $item['duration_label'] }}</span>
                        @endif
                    </div>
                    @if (! empty($item['starting_fare_formatted']))
                        <div class="mt-4 text-sm text-muted-foreground">
                            Starting from <span class="text-lg font-semibold text-primary">{{ $item['starting_fare_formatted'] }}</span>
                        </div>
                    @endif
                </a>
            @endforeach
        </div>
    </x-container>
</section>
