{{-- Service Layout v1 — 3-column grid (first item spans 2 cols) --}}
<section class="py-16 md:py-24">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="services">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($data as $idx => $service)
                    @include('features.service.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
