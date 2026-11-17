{{-- Blog Detail Sidebar v1 — Ad banner + related articles --}}
<aside class="md:col-span-1">
    <div class="sticky top-24 space-y-6">
        @if (!empty($data['ad_url']) && !empty($data['ad_img']))
            <a href="{{ $data['ad_url'] }}" target="_blank" rel="noopener noreferrer" class="block cursor-pointer overflow-hidden rounded-div shadow-sm ring-1 ring-border">
                <img src="{{ $data['ad_img'] }}" alt="" class="w-full" />
            </a>
        @endif

        @if (!empty($data['related_blogs']) && count($data['related_blogs']) > 0)
            <div class="rounded-div border border-border bg-card p-5 shadow-sm">
                <h3 class="mb-4 text-base font-bold">Related Articles</h3>
                <div class="space-y-4">
                    @foreach ($data['related_blogs'] as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="group flex cursor-pointer gap-3">
                            @if ($related->display_img)
                                <img src="{{ $related->display_img }}" alt="" class="h-14 w-14 shrink-0 rounded-div object-cover" />
                            @endif
                            <span class="text-sm leading-snug text-muted-foreground transition-colors group-hover:text-primary">
                                {{ $related->title }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</aside>
