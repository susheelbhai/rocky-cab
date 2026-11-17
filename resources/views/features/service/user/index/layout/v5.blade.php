{{-- Service Layout v5 — Expandable items (single column) --}}
<section class="pb-20 md:pb-28">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="services">
            <div class="mx-auto max-w-4xl space-y-6">
                @foreach ($data as $idx => $service)
                    @include('features.service.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
