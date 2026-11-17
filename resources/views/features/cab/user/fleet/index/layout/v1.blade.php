{{-- Fleet index layout v1 — category filter + 3-column grid --}}
@php
    $activeCategory = $filters['category'] ?? null;
    $chipBase = 'cursor-pointer rounded-button border px-4 py-2 text-sm font-medium transition-colors';
    $chipActive = 'border-primary bg-primary text-primary-foreground';
    $chipIdle = 'border-border bg-card text-card-foreground hover:border-primary';
@endphp
<section class="py-12 md:py-16">
    <x-container>
        <div class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('cab.fleet.index') }}" class="{{ $chipBase }} {{ $activeCategory ? $chipIdle : $chipActive }}">All</a>
            @foreach ($categories as $category)
                <a href="{{ route('cab.fleet.index', ['category' => $category['value']]) }}" class="{{ $chipBase }} {{ $activeCategory === $category['value'] ? $chipActive : $chipIdle }}">{{ $category['label'] }}</a>
            @endforeach
        </div>
        @if ($data->isEmpty())
            <div class="rounded-div border border-border bg-card p-8 text-center text-muted-foreground">No vehicles found.</div>
        @else
            <x-pagination.wrapper :data="$data" :type="$paginationType" route="cab.fleet.index">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($data as $vehicle)
                        @include('features.cab.user.fleet.index.card.index')
                    @endforeach
                </div>
            </x-pagination.wrapper>
        @endif
    </x-container>
</section>
