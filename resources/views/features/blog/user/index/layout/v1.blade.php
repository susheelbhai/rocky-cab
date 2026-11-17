{{-- Blog Layout v1 — Featured card + 3-column grid --}}
<section class="py-14 md:py-20">
    <x-container class="px-6 md:px-4">
        @if ($data->isNotEmpty())
            @php $featured = $data->first(); $rest = $data->skip(1); @endphp

            <x-cards.featured-card :item="$featured" :href="route('blog.show', $featured->slug)" />

            <x-pagination.wrapper :data="$data" :type="$paginationType" route="blog.index">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($rest as $idx => $blog)
                        @include('features.blog.user.index.card.index')
                    @endforeach
                </div>
            </x-pagination.wrapper>
        @endif
    </x-container>
</section>
