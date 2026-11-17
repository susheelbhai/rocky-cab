<section id="features" class="bg-muted/30 py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="grid items-center gap-10 md:grid-cols-5">
            <div class="md:col-span-2">
                @if($data?->why_us_image)
                    <img src="{{ $data->why_us_image }}" alt="Why us" class="w-full rounded-div shadow-lg" />
                @endif
            </div>
            <div class="md:col-span-3">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-1 w-8 rounded-full bg-primary"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary">Why Choose Us</span>
                </div>
                <h2 class="text-3xl font-black tracking-tight md:text-4xl">{{ $data?->why_us_heading }}</h2>
                <div class="mt-5 prose prose-base max-w-none text-muted-foreground">
                    {!! $data?->why_us_description !!}
                </div>
            </div>
        </div>
    </x-container>
</section>
