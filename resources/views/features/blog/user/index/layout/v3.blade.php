{{-- Blog Layout v3 — Masonry columns --}}
<section class="border-t border-border pb-20 pt-12 md:pb-28">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="blog.index">
            <div class="columns-1 gap-6 sm:columns-2 lg:columns-3">
                @foreach ($data as $idx => $blog)
                    @include('features.blog.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
