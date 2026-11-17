{{-- Service Detail Content v1 — Prose with section headings and accent bars --}}
<div>
    <p class="text-lg leading-relaxed text-muted-foreground md:text-xl">{{ $data['short_description'] }}</p>

    <div class="mt-10 space-y-10">
        <section>
            <h2 class="mb-4 flex items-center gap-2 text-xl font-bold md:text-2xl">
                <div class="h-1 w-6 rounded-full bg-primary"></div>
                Overview
            </h2>
            <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed">
                {!! $data['long_description1'] !!}
            </div>
        </section>

        <section>
            <h2 class="mb-4 flex items-center gap-2 text-xl font-bold md:text-2xl">
                <div class="h-1 w-6 rounded-full bg-primary"></div>
                How It Works
            </h2>
            <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed">
                {!! $data['long_description2'] !!}
            </div>
        </section>

        <section>
            <h2 class="mb-4 flex items-center gap-2 text-xl font-bold md:text-2xl">
                <div class="h-1 w-6 rounded-full bg-primary"></div>
                Why Choose Us
            </h2>
            <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed">
                {!! $data['long_description3'] !!}
            </div>
        </section>
    </div>
</div>
