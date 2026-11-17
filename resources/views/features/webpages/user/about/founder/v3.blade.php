{{-- About Founder v3 — Full Bleed Split --}}
<section class="relative">
    <div class="grid md:grid-cols-2">
        <div class="relative flex min-h-[300px] items-center justify-center bg-linear-to-br from-primary/8 to-accent/8 p-6 md:min-h-[600px] md:p-10">
            <div class="relative">
                <div class="absolute -inset-6 rounded-full bg-primary/5 blur-3xl"></div>
                <img
                    src="{{ $data->founder_image }}"
                    alt="Founder"
                    class="relative h-48 w-48 rounded-full object-cover shadow-2xl ring-4 ring-card sm:h-56 sm:w-56 md:h-72 md:w-72 lg:h-80 lg:w-80"
                />
            </div>
            <div class="absolute bottom-6 left-6 grid grid-cols-5 gap-2 opacity-20 md:bottom-8 md:left-8">
                @for ($i = 0; $i < 25; $i++)
                    <div class="h-1.5 w-1.5 rounded-full bg-primary md:h-2 md:w-2"></div>
                @endfor
            </div>
        </div>

        <div class="flex items-center p-6 md:p-14 lg:p-20">
            <div>
                <span class="inline-block rounded-full bg-primary/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-primary">
                    From the Founder
                </span>
                <h2 class="mt-6 text-2xl font-black leading-tight md:text-4xl">A Message of Care</h2>
                <div class="mt-6 text-5xl leading-none text-primary/20 md:mt-8 md:text-6xl">&ldquo;</div>
                <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed prose-strong:text-foreground md:prose-lg">
                    {!! $data->founder_message !!}
                </div>
                <div class="mt-6 border-t border-border pt-5 md:mt-8 md:pt-6">
                    <p class="text-sm font-bold text-foreground">{{ $hero['founder_name'] ?? 'The Founder' }}</p>
                    <p class="text-sm text-muted-foreground">{{ $hero['founder_designation'] ?? 'Leading with Purpose' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
