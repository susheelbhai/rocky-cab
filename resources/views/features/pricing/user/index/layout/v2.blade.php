{{-- Pricing Layout v2 — Category + sub-category pills stacked on top (no sidebar), full-width 3-column plan grid --}}
<x-container class="py-10">
    {{-- Category tabs --}}
    <div class="flex flex-wrap justify-center gap-3">
        @foreach ($categories as $category)
            <a href="{{ $category['url'] }}"
               class="cursor-pointer rounded-button px-5 py-2 text-sm font-medium transition-colors {{ $category['slug'] === $active['category_slug'] ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-muted/70' }}">
                {{ $category['title'] }}
            </a>
        @endforeach
    </div>

    @if (count($subCategories) > 0)
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            @foreach ($subCategories as $sub)
                <a href="{{ $sub['url'] }}"
                   class="cursor-pointer rounded-button border px-4 py-2 text-sm font-medium transition-colors {{ $sub['is_active'] ? 'border-primary bg-primary/10 text-primary' : 'border-border bg-card text-foreground hover:bg-muted/50' }}">
                    {{ $sub['title'] }}
                </a>
            @endforeach
        </div>
    @endif

    @php $activeSub = collect($subCategories)->firstWhere('is_active', true); @endphp
    <div class="mx-auto mt-8 max-w-2xl text-center">
        @if ($active['sub_title'])
            <h2 class="text-2xl font-bold text-foreground">{{ $active['sub_title'] }}</h2>
        @endif
        @if ($activeSub && ! empty($activeSub['short_description']))
            <p class="mt-2 text-sm text-muted-foreground">{{ $activeSub['short_description'] }}</p>
        @endif
    </div>

    @if (count($plans) > 0)
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($plans as $plan)
                @php $popular = $plan['is_popular'] == 1; @endphp
                <div class="relative flex flex-col rounded-div border p-6 {{ $popular ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-card text-card-foreground' }}">
                    @if ($popular)
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-button bg-warning px-3 py-1 text-xs font-semibold text-warning-foreground">⭐ Most Popular</span>
                    @endif

                    <div class="text-lg font-semibold">{{ $plan['title'] }}</div>
                    @if (! empty($plan['description']))
                        <div class="mt-1 text-sm {{ $popular ? 'text-primary-foreground/80' : 'text-muted-foreground' }}">{{ $plan['description'] }}</div>
                    @endif

                    <div class="mt-4 flex items-end gap-2">
                        @if ($plan['old_price'])
                            <span class="text-sm line-through {{ $popular ? 'text-primary-foreground/70' : 'text-muted-foreground' }}">₹{{ $plan['old_price'] }}</span>
                        @endif
                        <span class="text-3xl font-bold">₹{{ $plan['price'] }}</span>
                        @if ($plan['price_suffix'])
                            <span class="text-sm {{ $popular ? 'text-primary-foreground/80' : 'text-muted-foreground' }}">{{ $plan['price_suffix'] }}</span>
                        @endif
                    </div>

                    <ul class="mt-5 flex-1 space-y-2">
                        @foreach ($plan['features'] as $feature)
                            <li class="flex items-center gap-2 text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ $plan['checkout_url'] }}"
                       class="mt-6 cursor-pointer rounded-button px-4 py-2 text-center text-sm font-medium transition-colors {{ $popular ? 'bg-primary-foreground text-primary hover:bg-primary-foreground/90' : 'bg-primary text-primary-foreground hover:bg-primary/90' }}">
                        {{ $plan['button_text'] }}
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="mt-10 rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
            No plans available for this selection yet.
        </div>
    @endif
</x-container>
