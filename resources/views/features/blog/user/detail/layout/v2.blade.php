{{-- Blog Detail Layout v2 — Full-width centered content (no sidebar) --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-3xl">
            @include('features.blog.user.detail.content.index')
            @if(config('versionSwitcher.blog_detail.comments'))
                @include('features.blog.user.detail.comments.index')
            @endif
        </div>
    </x-container>
</section>
