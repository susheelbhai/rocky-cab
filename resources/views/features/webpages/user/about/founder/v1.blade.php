{{-- About Founder v1 — Cinematic split with decorative borders --}}
<section class="py-20 md:py-32 relative">
    <div class="absolute inset-0 opacity-[0.015]" style="background-image: radial-gradient(circle, currentColor 1px, transparent 1px); background-size: 24px 24px"></div>

    <x-container class="relative px-6 md:px-4">
        <div class="grid md:grid-cols-12 gap-8 md:gap-0 items-center max-w-6xl mx-auto">
            {{-- Founder Image --}}
            <div class="md:col-span-5 flex justify-center md:justify-start">
                <div class="relative">
                    <div class="absolute -inset-4 rounded-div border border-primary/20 rotate-3"></div>
                    <div class="absolute -inset-8 rounded-div border border-accent/10 -rotate-2"></div>

                    <div class="relative overflow-hidden rounded-div shadow-2xl">
                        <img
                            src="{{ $data->founder_image }}"
                            alt="Founder"
                            class="h-64 w-64 md:h-96 md:w-80 object-cover"
                        />
                        <div class="absolute inset-0 bg-linear-to-t from-black/20 to-transparent"></div>
                    </div>

                    <div class="absolute -bottom-4 -right-4 md:-right-8 rounded-div bg-primary px-4 py-2 shadow-lg">
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-primary-foreground">Founder</span>
                    </div>
                </div>
            </div>

            {{-- Message --}}
            <div class="md:col-span-7 md:pl-12 lg:pl-20">
                <div class="relative">
                    <span class="absolute -top-8 -left-4 text-[100px] md:text-[120px] font-serif text-primary/10 leading-none select-none hidden md:block">&ldquo;</span>

                    <div class="relative">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="h-px w-8 bg-primary"></div>
                            <span class="text-[11px] font-bold uppercase tracking-[0.3em] text-primary">From the Desk of Our Founder</span>
                        </div>

                        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed md:prose-lg italic">
                            {!! $data->founder_message !!}
                        </div>

                        <div class="mt-8 pt-6 border-t border-border">
                            <div class="h-px w-16 bg-primary mb-3"></div>
                            <p class="text-sm font-semibold text-foreground">{{ $hero['founder_name'] ?? 'The Founder' }}</p>
                            <p class="text-xs text-muted-foreground mt-1">{{ $hero['founder_designation'] ?? 'Leading with Purpose' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-container>
</section>
