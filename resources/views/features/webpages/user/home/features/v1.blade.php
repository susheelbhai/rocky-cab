<section id="features" class="bg-background2 py-20 md:py-28">
    <x-container class="grid items-center gap-12 px-4 md:grid-cols-2">
        {{-- Content --}}
        <div>
            <span class="text-sm font-semibold tracking-wider text-primary uppercase">Why Choose Us</span>
            <h2 class="mt-4 mb-6 text-3xl leading-tight font-bold md:text-4xl lg:text-5xl">
                {{ $data?->why_us_heading }}
            </h2>
            <div class="prose prose-sm max-w-none text-foreground md:prose-base prose-headings:text-foreground prose-p:mb-3 prose-p:text-foreground prose-li:text-foreground">
                {!! $data?->why_us_description !!}
            </div>

            {{-- Feature grid from controller --}}
            @if(!empty($featureCards))
            <div class="mt-8 grid grid-cols-2 gap-4">
                @foreach($featureCards as $card)
                <div class="rounded-div bg-card p-4 ring-1 ring-border">
                    <span class="inline-block h-6 w-6 text-primary">{!! $card['icon'] !!}</span>
                    <h3 class="mt-2 text-sm font-semibold">{{ $card['title'] }}</h3>
                    <p class="mt-1 text-xs text-muted-foreground">{{ $card['description'] }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Image --}}
        <div class="relative">
            <img
                src="{{ $data?->why_us_image }}"
                alt="Why Choose Us"
                width="800"
                height="600"
                class="w-full rounded-div shadow-lg ring-1 ring-border"
            />
        </div>
    </x-container>
</section>
