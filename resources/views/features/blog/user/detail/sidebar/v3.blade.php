{{-- Blog Detail Sidebar v3 — Minimal with large image related articles --}}
<aside class="md:col-span-1">
    <div class="sticky top-24 space-y-6">
        {{-- Ad --}}
        @if (!empty($data['ad_url']) && !empty($data['ad_img']))
            <a href="{{ $data['ad_url'] }}" target="_blank" rel="noopener noreferrer" class="block cursor-pointer overflow-hidden rounded-div shadow-sm ring-1 ring-border">
                <img src="{{ $data['ad_img'] }}" alt="" class="w-full" />
            </a>
        @endif

        {{-- Related blogs — large image cards --}}
        @if (!empty($data['related_blogs']) && count($data['related_blogs']) > 0)
            <div>
                <h3 class="mb-4 text-xs font-bold uppercase tracking-widest text-muted-foreground">You Might Also Like</h3>
                <div class="space-y-4">
                    @foreach ($data['related_blogs'] as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="group block cursor-pointer overflow-hidden rounded-div ring-1 ring-border transition-all hover:shadow-lg hover:ring-primary/30">
                            @if ($related->display_img)
                                <div class="h-32 overflow-hidden">
                                    <img src="{{ $related->display_img }}" alt="" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                </div>
                            @endif
                            <div class="bg-card p-4">
                                <span class="text-sm font-semibold leading-snug text-foreground transition-colors group-hover:text-primary">
                                    {{ $related->title }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</aside>
