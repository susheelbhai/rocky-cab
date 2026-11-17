{{-- Service Card v2 — Zigzag row (alternating image/text) --}}
<a href="{{ route('serviceDetail', $service->slug) }}" class="group block cursor-pointer">
    <div class="grid items-center gap-8 md:grid-cols-2">
        <div class="overflow-hidden rounded-div shadow-lg ring-1 ring-border {{ $idx % 2 === 1 ? 'md:order-2' : '' }}">
            @if ($service->display_img)
                <img src="{{ $service->display_img }}" alt="{{ $service->title }}" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105 md:h-72" />
            @else
                <div class="flex h-56 w-full items-center justify-center bg-primary/5 md:h-72">
                    <span class="text-6xl font-black text-primary/10">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
            @endif
        </div>

        <div class="{{ $idx % 2 === 1 ? 'md:order-1 md:text-right' : '' }}">
            <span class="text-xs font-bold uppercase tracking-widest text-primary">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
            <h2 class="mt-3 text-2xl font-bold transition-colors group-hover:text-primary md:text-3xl">{{ $service->title }}</h2>
            <p class="mt-4 text-base leading-relaxed text-muted-foreground">{{ $service->short_description }}</p>
            <div class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-primary transition-all group-hover:gap-3 {{ $idx % 2 === 1 ? 'md:flex-row-reverse' : '' }}">
                <span>Read More</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </div>
        </div>
    </div>
</a>
