@props(['item', 'href'])

<a href="{{ $href }}" class="group mb-12 block cursor-pointer">
    <div class="grid overflow-hidden rounded-div ring-1 ring-border md:grid-cols-2">
        @if ($item->display_img)
            <div class="h-56 overflow-hidden md:h-auto">
                <img src="{{ $item->display_img }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
            </div>
        @endif
        <div class="flex flex-col justify-center bg-card p-8 md:p-12">
            @if ($item->category)<span class="mb-3 text-xs font-bold uppercase tracking-widest text-primary">{{ $item->category }}</span>@endif
            <h2 class="text-2xl font-bold transition-colors group-hover:text-primary md:text-3xl">{{ $item->title }}</h2>
            <p class="mt-3 line-clamp-3 text-muted-foreground">{{ $item->short_description }}</p>
            <span class="mt-5 text-sm font-semibold text-primary">Read Article →</span>
        </div>
    </div>
</a>
