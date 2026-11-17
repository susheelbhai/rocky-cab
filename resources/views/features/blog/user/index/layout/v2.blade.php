{{-- Blog Layout v2 — Single-column list --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="blog.index">
            <div class="mx-auto max-w-4xl space-y-6">
                @foreach ($data as $idx => $blog)
                    @include('features.blog.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>
