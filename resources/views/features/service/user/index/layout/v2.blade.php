{{-- Service Layout v2 — Zigzag rows (alternating image/text) --}}
<section class="py-16 md:py-24">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="services">
            <div class="space-y-12 md:space-y-20">
                @foreach ($data as $idx => $service)
                    @include('features.service.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
