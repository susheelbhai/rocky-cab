{{-- Cab Route Detail Layout v1 — summary, description, travel tips and related routes --}}
<section class="py-12 md:py-16">
    <x-container>
        <h1 class="text-3xl font-black tracking-tight md:text-5xl">{{ $data['title'] }}</h1>
        <div class="mt-4 flex flex-wrap gap-x-6 gap-y-1 text-muted-foreground">
            <span>{{ $data['distance_label'] }}</span>
            <span>{{ $data['duration_label'] }}</span>
            <span>Starting from <span class="font-semibold text-primary">{{ $data['starting_fare_formatted'] }}</span></span>
        </div>
        @if (! empty($data['description']))
            <p class="mt-6 text-muted-foreground">{{ $data['description'] }}</p>
        @endif
        @if (! empty($data['travel_tips']))
            <div class="mt-10 rounded-div border border-border bg-card p-6">
                <h2 class="text-xl font-bold">Travel Tips</h2>
                <p class="mt-3 whitespace-pre-line text-sm text-muted-foreground">{{ $data['travel_tips'] }}</p>
            </div>
        @endif
        @if (! empty($relatedRoutes))
            <div class="mt-10">
                <h2 class="text-xl font-bold">Related Routes</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($relatedRoutes as $related)
                        <a href="{{ $related['url'] }}" class="block cursor-pointer rounded-div border border-border bg-card p-4 text-card-foreground hover:border-primary/40">
                            <div class="font-semibold">{{ $related['title'] }}</div>
                            <div class="mt-1 text-sm text-muted-foreground">{{ $related['distance_label'] }} · from {{ $related['starting_fare_formatted'] }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </x-container>
</section>
