@props(['item', 'href', 'index' => 0])

<a href="{{ $href }}" class="group block cursor-pointer">
    <div class="border-b border-border py-8 transition-all md:py-10">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4 md:gap-6">
                @if ($item->display_img)
                    <div class="shrink-0">
                        <div class="h-14 w-14 overflow-hidden rounded-full ring-2 ring-primary/10 transition-all group-hover:ring-primary/40 md:h-16 md:w-16">
                            <img src="{{ $item->display_img }}" alt="{{ $item->title }}" class="h-full w-full object-cover" />
                        </div>
                    </div>
                @else
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-primary/5 ring-2 ring-primary/10 md:h-16 md:w-16">
                        <span class="text-lg font-black text-primary/40">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                @endif
                <div>
                    <div class="mb-1 flex flex-wrap items-center gap-2">
                        @if ($item->category)<span class="text-[10px] font-bold uppercase tracking-widest text-primary">{{ $item->category }}</span>@endif
                        @if ($item->created_date)<span class="text-[10px] text-muted-foreground">• {{ $item->created_date }}</span>@endif
                    </div>
                    <h3 class="text-xl font-bold transition-colors group-hover:text-primary md:text-2xl">{{ $item->title }}</h3>
                    <div class="mt-2 max-h-0 overflow-hidden text-sm leading-relaxed text-muted-foreground transition-all duration-500 group-hover:max-h-40 md:text-base">
                        <p class="pb-2">{{ $item->short_description }}</p>
                        <span class="inline-flex items-center gap-1 text-sm font-semibold text-primary">Read Article →</span>
                    </div>
                </div>
            </div>
            <div class="shrink-0 pt-1">
                <div class="flex h-8 w-8 items-center justify-center rounded-full border border-border transition-all group-hover:rotate-45 group-hover:border-primary group-hover:bg-primary group-hover:text-primary-foreground">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</a>
