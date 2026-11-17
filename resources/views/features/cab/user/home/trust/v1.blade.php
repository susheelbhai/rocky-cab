{{-- Cab home / trust — v1: grid of trust points (title + description). Expects $data = list of {title, description} --}}
<section class="py-12">
    <x-container>
        <h2 class="mb-6 text-2xl font-semibold text-foreground">Why Choose Us</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($data as $point)
                <div class="rounded-div border border-border bg-card p-5 text-card-foreground">
                    <h3 class="text-lg font-semibold text-foreground">{{ $point['title'] }}</h3>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $point['description'] }}</p>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
