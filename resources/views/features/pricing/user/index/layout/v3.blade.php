{{-- Pricing Layout v3 — Sidebar left, plans as full-width horizontal rows (price left, features center, CTA right) --}}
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

    <div class="mt-8 flex flex-col gap-8 md:flex-row">
        {{-- Sub-category sidebar --}}
        <aside class="w-full md:w-64 md:shrink-0">
            @php $activeSub = collect($subCategories)->firstWhere('is_active', true); @endphp
            @if ($activeSub && ! empty($activeSub['short_description']))
                <div class="mb-4 rounded-div border border-border bg-card p-4 text-sm text-muted-foreground">{{ $activeSub['short_description'] }}</div>
            @endif
            <ul class="rounded-div border border-border bg-card">
                @foreach ($subCategories as $sub)
                    <li class="border-b border-border last:border-b-0">
                        <a href="{{ $sub['url'] }}"
                           class="flex cursor-pointer items-center justify-between px-4 py-3 text-sm transition-colors {{ $sub['is_active'] ? 'bg-primary/10 font-semibold text-primary' : 'text-foreground hover:bg-muted/50' }}">
                            <span>{{ $sub['title'] }}</span>
                            @if ($sub['is_active'])
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        {{-- Plans as horizontal rows --}}
        <div class="flex-1">
            @if ($active['sub_title'])
                <h2 class="mb-6 text-2xl font-bold text-foreground">{{ $active['sub_title'] }}</h2>
            @endif

            @if (count($plans) > 0)
                <div class="space-y-4">
                    @foreach ($plans as $plan)
                        @php $popular = $plan['is_popular'] == 1; @endphp
                        <div class="flex flex-col gap-4 rounded-div border p-6 md:flex-row md:items-center {{ $popular ? 'border-primary bg-primary/5' : 'border-border bg-card' }}">
                            <div class="md:w-56 md:shrink-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-semibold text-foreground">{{ $plan['title'] }}</span>
                                    @if ($popular)
                                        <span class="rounded-button bg-warning px-2 py-0.5 text-xs font-semibold text-warning-foreground">⭐ Popular</span>
                                    @endif
                                </div>
                                @if (! empty($plan['description']))
                                    <div class="mt-1 text-sm text-muted-foreground">{{ $plan['description'] }}</div>
                                @endif
                                <div class="mt-3 flex items-end gap-2">
                                    @if ($plan['old_price'])
                                        <span class="text-sm text-muted-foreground line-through">₹{{ $plan['old_price'] }}</span>
                                    @endif
                                    <span class="text-2xl font-bold text-foreground">₹{{ $plan['price'] }}</span>
                                    @if ($plan['price_suffix'])
                                        <span class="text-sm text-muted-foreground">{{ $plan['price_suffix'] }}</span>
                                    @endif
                                </div>
                            </div>

                            <ul class="grid flex-1 gap-2 sm:grid-cols-2">
                                @foreach ($plan['features'] as $feature)
                                    <li class="flex items-center gap-2 text-sm text-foreground">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="md:w-40 md:shrink-0">
                                <a href="{{ $plan['checkout_url'] }}"
                                   class="block cursor-pointer rounded-button bg-primary px-4 py-2 text-center text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                                    {{ $plan['button_text'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                    No plans available for this selection yet.
                </div>
            @endif
        </div>
    </div>
</x-container>
