<section id="features" class="bg-background py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-4xl text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Why Choose Us</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-5xl">{{ $data?->why_us_heading }}</h2>
            <div class="mx-auto mt-6 prose prose-base max-w-2xl text-muted-foreground">
                {!! $data?->why_us_description !!}
            </div>
            @if($data?->why_us_image)
                <img src="{{ $data->why_us_image }}" alt="Why us" class="mx-auto mt-10 w-full max-w-2xl rounded-div shadow-lg" />
            @endif
        </div>
    </x-container>
</section>
