{{-- Blog Detail Layout v3 — Sidebar left (1/3 + 2/3 grid) --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        @php $showSidebar = config('versionSwitcher.blog_detail.sidebar'); @endphp
        <div class="{{ $showSidebar ? 'grid gap-10 md:grid-cols-3' : '' }}">
            @if($showSidebar)
                @include('features.blog.user.detail.sidebar.index')
            @endif
            <div class="{{ $showSidebar ? 'md:col-span-2' : '' }}">
                @include('features.blog.user.detail.content.index')
                @if(config('versionSwitcher.blog_detail.comments'))
                    @include('features.blog.user.detail.comments.index')
                @endif
            </div>
        </div>
    </x-container>
</section>
