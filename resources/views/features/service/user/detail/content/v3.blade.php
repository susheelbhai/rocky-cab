{{-- Service Detail Content v3 — Magazine style with numbered sections --}}
<div>
    <p class="text-xl font-light leading-relaxed text-foreground/70 first-letter:float-left first-letter:mr-3 first-letter:text-6xl first-letter:font-black first-letter:text-primary md:text-2xl">
        {{ $data['short_description'] }}
    </p>

    <div class="mt-12 space-y-12">
        <div>
            <div class="mb-6 flex items-center gap-4">
                <span class="text-4xl font-black text-primary/15">01</span>
                <h2 class="text-xl font-bold md:text-2xl">Overview</h2>
            </div>
            <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] md:prose-lg">
                {!! $data['long_description1'] !!}
            </div>
        </div>

        <div class="h-px bg-border"></div>

        <div>
            <div class="mb-6 flex items-center gap-4">
                <span class="text-4xl font-black text-primary/15">02</span>
                <h2 class="text-xl font-bold md:text-2xl">How It Works</h2>
            </div>
            <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] md:prose-lg">
                {!! $data['long_description2'] !!}
            </div>
        </div>

        <div class="h-px bg-border"></div>

        <div>
            <div class="mb-6 flex items-center gap-4">
                <span class="text-4xl font-black text-primary/15">03</span>
                <h2 class="text-xl font-bold md:text-2xl">Why Choose Us</h2>
            </div>
            <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] md:prose-lg">
                {!! $data['long_description3'] !!}
            </div>
        </div>
    </div>
</div>
