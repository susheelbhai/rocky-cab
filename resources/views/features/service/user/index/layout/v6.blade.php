{{-- Service Layout v6 — Bento grid (mixed sizes) --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="services">
            <div class="grid gap-4 md:grid-cols-3 md:gap-5">
                @foreach ($data as $idx => $service)
                    @include('features.service.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
