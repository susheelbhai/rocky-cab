{{-- Blog Detail Sidebar v2 — Compact card with category + recent posts --}}
<aside class="md:col-span-1">
    <div class="sticky top-24 space-y-6">
        {{-- Category badge --}}
        @if (!empty($data['category']))
            <div class="rounded-div bg-primary/5 p-5 ring-1 ring-primary/20">
                <span class="text-xs font-bold uppercase tracking-widest text-primary">Category</span>
                <p class="mt-2 text-lg font-bold">{{ $data['category'] }}</p>
            </div>
        @endif

        {{-- Author info --}}
        @if (!empty($data['author']))
            <div class="rounded-div border border-border bg-card p-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary">
                        {{ strtoupper(substr($data['author'], 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold">{{ $data['author'] }}</p>
                        <p class="text-xs text-muted-foreground">Author</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Ad --}}
        @if (!empty($data['ad_url']) && !empty($data['ad_img']))
            <a href="{{ $data['ad_url'] }}" target="_blank" rel="noopener noreferrer" class="block cursor-pointer overflow-hidden rounded-div shadow-sm ring-1 ring-border">
                <img src="{{ $data['ad_img'] }}" alt="" class="w-full" />
            </a>
        @endif

        {{-- Related --}}
        @if (!empty($data['related_blogs']) && count($data['related_blogs']) > 0)
            <div class="rounded-div border border-border bg-card p-5">
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wider text-muted-foreground">Recent Posts</h3>
                <div class="space-y-3">
                    @foreach ($data['related_blogs'] as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="group block cursor-pointer rounded-div bg-muted/50 p-3 transition-colors hover:bg-muted">
                            <span class="text-sm font-medium leading-snug text-foreground transition-colors group-hover:text-primary">
                                {{ $related->title }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</aside>
