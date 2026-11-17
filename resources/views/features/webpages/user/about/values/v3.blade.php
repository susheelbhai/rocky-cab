{{-- About Values v3 — Full-Width on Primary Background --}}
<section class="bg-primary py-16 text-primary-foreground md:py-28">
    <x-container class="px-6 md:px-4">
        <h2 class="mb-4 text-center text-3xl font-black md:text-4xl">What We Stand For</h2>
        <p class="mx-auto mb-12 max-w-xl text-center text-primary-foreground/70 md:mb-16">
            {{ $hero['cta_subtitle'] ?? 'The principles that guide every decision we make.' }}
        </p>

        <div class="grid gap-px overflow-hidden rounded-div bg-primary-foreground/10 md:grid-cols-3">
            <div class="bg-primary p-6 md:p-10">
                <span class="text-5xl font-black text-primary-foreground/10 md:text-6xl">01</span>
                <h3 class="mt-4 text-xl font-bold">Our Objective</h3>
                <div class="mt-4 prose prose-sm max-w-none text-primary-foreground/80 prose-p:mb-2 prose-ul:mb-2 prose-li:text-primary-foreground/80">
                    {!! $data->objective !!}
                </div>
            </div>
            <div class="bg-primary p-6 md:p-10">
                <span class="text-5xl font-black text-primary-foreground/10 md:text-6xl">02</span>
                <h3 class="mt-4 text-xl font-bold">Our Mission</h3>
                <div class="mt-4 prose prose-sm max-w-none text-primary-foreground/80 prose-p:mb-2 prose-ul:mb-2 prose-li:text-primary-foreground/80">
                    {!! $data->mission !!}
                </div>
            </div>
            <div class="bg-primary p-6 md:p-10">
                <span class="text-5xl font-black text-primary-foreground/10 md:text-6xl">03</span>
                <h3 class="mt-4 text-xl font-bold">Our Vision</h3>
                <div class="mt-4 prose prose-sm max-w-none text-primary-foreground/80 prose-p:mb-2 prose-ul:mb-2 prose-li:text-primary-foreground/80">
                    {!! $data->vision !!}
                </div>
            </div>
        </div>
    </x-container>
</section>
