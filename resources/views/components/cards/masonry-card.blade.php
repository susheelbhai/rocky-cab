@props(['item', 'href', 'index' => 0])

<a href="{{ $href }}" class="group mb-6 block cursor-pointer break-inside-avoid">
    <div class="overflow-hidden rounded-div bg-card ring-1 ring-border transition-all hover:ring-primary/30 hover:shadow-lg">
        @if ($item->display_img)
            <div class="overflow-hidden {{ $index % 3 === 0 ? 'h-56' : 'h-40' }}">
                <img src="{{ $item->display_img }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
            </div>
        @endif
        <div class="p-5">
            @if ($item->category)<span class="mb-2 inline-block rounded-full bg-primary/10 px-3 py-0.5 text-[10px] font-bold uppercase tracking-widest text-primary">{{ $item->category }}</span>@endif
            <h3 class="text-base font-bold transition-colors group-hover:text-primary md:text-lg">{{ $item->title }}</h3>
            <p class="mt-2 line-clamp-3 text-sm text-muted-foreground">{{ $item->short_description }}</p>
        </div>
    </div>
</a>
