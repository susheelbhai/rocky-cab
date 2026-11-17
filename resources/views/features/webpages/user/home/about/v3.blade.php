<section id="about" class="bg-muted/30 py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="grid items-center gap-10 md:grid-cols-5">
            {{-- Image — takes 2 cols --}}
            <div class="relative md:col-span-2">
                <div class="absolute -inset-3 rounded-div bg-primary/5 -rotate-2"></div>
                <img
                    src="{{ $data?->about_image }}"
                    alt="About"
                    class="relative w-full rounded-div object-cover shadow-lg"
                />
            </div>

            {{-- Text — takes 3 cols --}}
            <div class="md:col-span-3">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-1 w-8 rounded-full bg-primary"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary">About Us</span>
                </div>
                <h2 class="text-3xl font-black tracking-tight md:text-4xl">
                    {{ $data?->about_heading }}
                </h2>
                <div class="mt-5 prose prose-base max-w-none text-muted-foreground prose-p:leading-relaxed md:prose-lg">
                    {!! $data?->about_description !!}
                </div>
                <a href="#appointment" class="mt-6 inline-block cursor-pointer">
                    <button class="cursor-pointer rounded-button bg-primary px-6 py-3 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
                        Learn More
                    </button>
                </a>
            </div>
        </div>
    </x-container>
</section>
