@props(['item', 'href'])

<a href="{{ $href }}" class="group block cursor-pointer">
    <div class="flex h-full flex-col overflow-hidden rounded-div ring-1 ring-border transition-all hover:-translate-y-1 hover:shadow-lg hover:ring-primary/30">
        @if ($item->display_img)
            <div class="h-44 overflow-hidden">
                <img src="{{ $item->display_img }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
            </div>
        @endif
        <div class="flex flex-1 flex-col bg-card p-5">
            @if ($item->category)<span class="mb-2 text-[11px] font-bold uppercase tracking-widest text-primary">{{ $item->category }}</span>@endif
            <h3 class="text-lg font-bold transition-colors group-hover:text-primary">{{ $item->title }}</h3>
            <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">{{ $item->short_description }}</p>
        </div>
    </div>
</a>
