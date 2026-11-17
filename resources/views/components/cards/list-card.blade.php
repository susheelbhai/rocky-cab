@props(['item', 'href'])

<a href="{{ $href }}" class="group block cursor-pointer">
    <div class="flex overflow-hidden rounded-div border border-border bg-card transition-all hover:border-primary/30 hover:shadow-lg">
        @if ($item->display_img)
            <div class="hidden w-48 shrink-0 overflow-hidden sm:block md:w-56">
                <img src="{{ $item->display_img }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
            </div>
        @endif
        <div class="flex flex-1 items-center justify-between gap-4 p-5 md:p-7">
            <div>
                @if ($item->category)<span class="mb-1 block text-[11px] font-bold uppercase tracking-widest text-primary">{{ $item->category }}</span>@endif
                <h3 class="text-lg font-bold transition-colors group-hover:text-primary md:text-xl">{{ $item->title }}</h3>
                <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">{{ $item->short_description }}</p>
            </div>
            <div class="shrink-0">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted transition-all group-hover:bg-primary group-hover:text-primary-foreground">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</a>
