{{-- About Values v2 — Staggered Cards --}}
<section class="bg-muted/50 py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-14 text-center">
            <span class="text-sm font-semibold uppercase tracking-wider text-primary">What Drives Us</span>
            <h2 class="mt-3 text-3xl font-bold md:text-4xl">What We Stand For</h2>
            <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">
                Our core principles guide every decision we make and every project we take on.
            </p>
        </div>

        <div class="mx-auto max-w-4xl space-y-6">
            {{-- Objective --}}
            <div class="group relative overflow-hidden rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition-all duration-300 hover:-translate-y-1 hover:shadow-lg md:p-8 md:ml-0">
                <div class="absolute inset-0 bg-linear-to-r from-primary/20 to-primary/5 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                <div class="relative flex items-start gap-4 md:gap-5">
                    <div class="hidden shrink-0 md:block">
                        <span class="text-5xl font-black text-primary/15 transition-colors group-hover:text-primary/30">01</span>
                    </div>
                    <div class="shrink-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-div bg-primary/10 shadow-sm ring-1 ring-primary/20 transition-transform duration-300 group-hover:scale-110">
                            <svg class="h-6 w-6 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" /><circle cx="12" cy="12" r="6" /><circle cx="12" cy="12" r="2" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-3 text-lg font-bold md:text-xl">Our Objective</h3>
                        <div class="prose prose-sm max-w-none text-muted-foreground prose-p:mb-2 prose-ul:mb-2">
                            {!! $data->objective !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mission --}}
            <div class="group relative overflow-hidden rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition-all duration-300 hover:-translate-y-1 hover:shadow-lg md:ml-8 md:p-8">
                <div class="absolute inset-0 bg-linear-to-r from-accent/20 to-accent/5 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                <div class="relative flex items-start gap-4 md:gap-5">
                    <div class="hidden shrink-0 md:block">
                        <span class="text-5xl font-black text-primary/15 transition-colors group-hover:text-primary/30">02</span>
                    </div>
                    <div class="shrink-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-div bg-primary/10 shadow-sm ring-1 ring-primary/20 transition-transform duration-300 group-hover:scale-110">
                            <svg class="h-6 w-6 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4a2 2 0 012-2h2l3-3V3h4v9l3 3h2a2 2 0 012 2v4" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-3 text-lg font-bold md:text-xl">Our Mission</h3>
                        <div class="prose prose-sm max-w-none text-muted-foreground prose-p:mb-2 prose-ul:mb-2">
                            {!! $data->mission !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Vision --}}
            <div class="group relative overflow-hidden rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition-all duration-300 hover:-translate-y-1 hover:shadow-lg md:ml-16 md:p-8">
                <div class="absolute inset-0 bg-linear-to-r from-primary/15 to-accent/10 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                <div class="relative flex items-start gap-4 md:gap-5">
                    <div class="hidden shrink-0 md:block">
                        <span class="text-5xl font-black text-primary/15 transition-colors group-hover:text-primary/30">03</span>
                    </div>
                    <div class="shrink-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-div bg-primary/10 shadow-sm ring-1 ring-primary/20 transition-transform duration-300 group-hover:scale-110">
                            <svg class="h-6 w-6 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-3 text-lg font-bold md:text-xl">Our Vision</h3>
                        <div class="prose prose-sm max-w-none text-muted-foreground prose-p:mb-2 prose-ul:mb-2">
                            {!! $data->vision !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-container>
</section>
