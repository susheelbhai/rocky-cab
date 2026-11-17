{{-- About Values v1 — Bento Grid --}}
<section class="py-20 md:py-32 bg-muted/30 relative">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-px h-20 bg-linear-to-b from-transparent via-primary/40 to-transparent"></div>

    <x-container class="px-6 md:px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-6xl font-black tracking-tight">
                What We
                <span class="text-primary">Stand For</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 md:gap-5 max-w-5xl mx-auto">
            {{-- OBJECTIVE --}}
            <div class="md:col-span-4 group relative rounded-div bg-card p-6 md:p-10 ring-1 ring-border overflow-hidden transition-all duration-500 hover:ring-primary/30 hover:shadow-2xl">
                <span class="absolute -right-4 -top-4 text-[100px] md:text-[140px] font-black text-primary/[0.04] leading-none select-none transition-all duration-500 group-hover:text-primary/[0.08]">01</span>
                <div class="relative">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-2 w-2 rounded-full bg-primary animate-pulse"></div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-primary">Objective</span>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-bold mb-4">Why We Exist</h3>
                    <div class="prose prose-sm max-w-none text-muted-foreground prose-p:mb-3 prose-ul:mb-3">
                        {!! $data->objective !!}
                    </div>
                </div>
            </div>

            {{-- MISSION --}}
            <div class="md:col-span-2 md:row-span-2 group relative rounded-div bg-card p-6 md:p-8 ring-1 ring-border overflow-hidden transition-all duration-500 hover:ring-primary/30 hover:shadow-2xl flex flex-col">
                <span class="absolute -right-2 -bottom-4 text-[80px] md:text-[100px] font-black text-primary/[0.04] leading-none select-none transition-all duration-500 group-hover:text-primary/[0.08]">02</span>
                <div class="relative flex-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-2 w-2 rounded-full bg-accent animate-pulse"></div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-accent-foreground">Mission</span>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold mb-4">What We Do</h3>
                    <div class="prose prose-sm max-w-none text-muted-foreground prose-p:mb-3 prose-ul:mb-3">
                        {!! $data->mission !!}
                    </div>
                </div>
            </div>

            {{-- VISION --}}
            <div class="md:col-span-4 group relative rounded-div bg-linear-to-br from-primary/5 via-card to-accent/5 p-6 md:p-10 ring-1 ring-border overflow-hidden transition-all duration-500 hover:ring-primary/30 hover:shadow-2xl">
                <span class="absolute -left-2 -bottom-4 text-[90px] md:text-[120px] font-black text-primary/[0.04] leading-none select-none transition-all duration-500 group-hover:text-primary/[0.08]">03</span>
                <div class="relative">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-2 w-2 rounded-full bg-primary"></div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-primary">Vision</span>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-bold mb-4">Where We're Going</h3>
                    <div class="prose prose-sm max-w-none text-muted-foreground prose-p:mb-3 prose-ul:mb-3">
                        {!! $data->vision !!}
                    </div>
                </div>
            </div>
        </div>
    </x-container>
</section>
