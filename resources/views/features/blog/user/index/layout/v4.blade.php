{{-- Blog Layout v4 — Stacked rows --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="blog.index">
            <div class="space-y-4">
                @foreach ($data as $idx => $blog)
                    @include('features.blog.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
