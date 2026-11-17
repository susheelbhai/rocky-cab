{{-- Cab Routes Layout v1 — search bar, 3-column card grid, empty state --}}
<section class="py-12 md:py-16">
    <x-container>
        <div class="mb-8 max-w-sm">
            <x-table.element.search-input name="q" :value="$filters['q'] ?? ''" placeholder="Search by city or route" :action="route('cab.routes.index')" />
        </div>
        @if ($data->isEmpty())
            <div class="rounded-div border border-border bg-card p-10 text-center">
                <div class="text-muted-foreground">{{ $emptyState['message'] }}</div>
                <a href="{{ $emptyState['cta_url'] }}" class="mt-4 inline-flex h-10 cursor-pointer items-center justify-center rounded-button bg-primary px-5 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    {{ $emptyState['cta_label'] }}
                </a>
            </div>
        @else
            <x-pagination.wrapper :data="$data" :type="$paginationType" route="cab.routes.index">
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($data as $cabRoute)
                        @include('features.cab.user.routes.index.card.index')
                    @endforeach
                </div>
            </x-pagination.wrapper>
        @endif
    </x-container>
</section>
