@props(['item', 'href'])

<a href="{{ $href }}" class="group block cursor-pointer">
    <div class="flex overflow-hidden rounded-div border border-border bg-card transition-all duration-300 hover:border-primary/30 hover:shadow-lg">
        <div class="w-1.5 shrink-0 bg-primary/20 transition-colors group-hover:bg-primary"></div>
        <div class="flex flex-1 items-center gap-4 p-5 md:gap-6 md:p-7">
            @if ($item->display_img)
                <div class="hidden shrink-0 sm:block">
                    <div class="h-16 w-16 overflow-hidden rounded-div ring-1 ring-border">
                        <img src="{{ $item->display_img }}" alt="{{ $item->title }}" class="h-full w-full object-cover" />
                    </div>
                </div>
            @endif
            <div class="flex-1">
                <div class="mb-1 flex flex-wrap items-center gap-2">
                    @if ($item->category)<span class="text-[10px] font-bold uppercase tracking-widest text-primary">{{ $item->category }}</span>@endif
                    @if ($item->created_date)<span class="text-[10px] text-muted-foreground">• {{ $item->created_date }}</span>@endif
                </div>
                <h3 class="text-lg font-bold transition-colors group-hover:text-primary md:text-xl">{{ $item->title }}</h3>
                <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">{{ $item->short_description }}</p>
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
