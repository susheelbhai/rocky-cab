{{-- Service Detail Hero v2 — Minimal centered on muted background --}}
<section class="border-b border-border bg-muted/30 py-16 md:py-24">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-3xl text-center">
            <span class="mb-4 inline-block text-xs font-bold uppercase tracking-widest text-primary">Service</span>
            <h1 class="text-3xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl">{{ $data['title'] }}</h1>
            <p class="mt-4 text-lg text-muted-foreground">{{ $data['short_description'] }}</p>
            @if (!empty($data['display_img']))
                <div class="mt-10 overflow-hidden rounded-div shadow-lg ring-1 ring-border">
                    <img src="{{ $data['display_img'] }}" alt="{{ $data['title'] }}" class="h-64 w-full object-cover md:h-96" />
                </div>
            @endif
        </div>
    </x-container>
</section>
