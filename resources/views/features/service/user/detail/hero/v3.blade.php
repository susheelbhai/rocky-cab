{{-- Service Detail Hero v3 — Split layout (image left, text right) --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        <div class="grid items-center gap-8 md:grid-cols-2">
            @if (!empty($data['display_img']))
                <div class="overflow-hidden rounded-div shadow-xl ring-1 ring-border">
                    <img src="{{ $data['display_img'] }}" alt="{{ $data['title'] }}" class="h-64 w-full object-cover md:h-96" />
                </div>
            @endif
            <div>
                <span class="mb-3 inline-block rounded-full bg-primary/10 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary">Service</span>
                <h1 class="text-3xl font-black leading-tight tracking-tight md:text-4xl lg:text-5xl">{{ $data['title'] }}</h1>
                <p class="mt-4 text-lg text-muted-foreground">{{ $data['short_description'] }}</p>
            </div>
        </div>
    </x-container>
</section>
