{{-- Service Card v3 — Numbered list item --}}
<a href="{{ route('serviceDetail', $service->slug) }}" class="group block border-b border-border py-10 transition-colors hover:bg-muted/30 md:py-14 cursor-pointer">
    <div class="grid items-center gap-6 md:grid-cols-12">
        <div class="md:col-span-1">
            <span class="text-3xl font-black text-primary/20 transition-colors group-hover:text-primary/50 md:text-4xl">
                {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>
        <div class="md:col-span-8">
            <h2 class="text-2xl font-bold transition-colors group-hover:text-primary md:text-3xl">{{ $service->title }}</h2>
            <p class="mt-3 max-w-2xl text-base text-muted-foreground">{{ $service->short_description }}</p>
        </div>
        <div class="flex md:col-span-3 md:justify-end">
            <div class="flex h-12 w-12 items-center justify-center rounded-full border border-border transition-all group-hover:border-primary group-hover:bg-primary group-hover:text-primary-foreground">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7v10" />
                </svg>
            </div>
        </div>
    </div>
</a>
