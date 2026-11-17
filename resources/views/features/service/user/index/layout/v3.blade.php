{{-- Service Layout v3 — Numbered list (border-separated items) --}}
<section class="border-t border-border pb-20">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="services">
            @foreach ($data as $idx => $service)
                @include('features.service.user.index.card.index')
            @endforeach
        </x-pagination.wrapper>
    </x-container>
</section>
