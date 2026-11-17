{{-- About Founder v2 — Card-based with glow ring --}}
<section class="relative overflow-hidden py-20 md:py-28">
    <div class="absolute inset-0 bg-linear-to-br from-primary/3 via-transparent to-accent/3"></div>

    <x-container class="relative px-6 md:px-4">
        <div class="mx-auto max-w-5xl">
            <div class="mb-12 text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary">Leadership</span>
                <h2 class="mt-3 text-3xl font-bold md:text-4xl">A Message from Our Founder</h2>
            </div>

            <div class="overflow-hidden rounded-div bg-card shadow-xl ring-1 ring-border">
                <div class="grid md:grid-cols-5">
                    {{-- Founder Image --}}
                    <div class="relative flex items-center justify-center bg-linear-to-br from-primary/10 via-accent/5 to-primary/10 p-8 md:col-span-2 md:p-10">
                        <div class="relative">
                            <div class="absolute -inset-2 rounded-full bg-linear-to-tr from-primary/30 via-accent/30 to-primary/30 blur-md"></div>
                            <div class="relative rounded-full bg-card p-1.5 shadow-lg">
                                <img
                                    src="{{ $data->founder_image }}"
                                    alt="Founder"
                                    class="h-44 w-44 rounded-full object-cover md:h-56 md:w-56"
                                />
                            </div>
                        </div>
                    </div>

                    {{-- Founder Message --}}
                    <div class="relative p-6 md:col-span-3 md:p-10 lg:p-12">
                        <svg class="absolute right-6 top-6 h-16 w-16 text-primary/5 md:h-20 md:w-20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11h4v10H0z" />
                        </svg>

                        <div class="relative">
                            <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-primary/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11h4v10H0z" />
                                </svg>
                                Founder's Note
                            </div>

                            <div class="prose max-w-none text-muted-foreground md:prose-lg prose-p:mb-4 prose-p:leading-relaxed">
                                {!! $data->founder_message !!}
                            </div>

                            <div class="mt-6 pt-4 border-t border-border">
                                <p class="text-sm font-semibold text-foreground">{{ $hero['founder_name'] ?? 'The Founder' }}</p>
                                <p class="text-xs text-muted-foreground mt-1">{{ $hero['founder_designation'] ?? 'Leading with Purpose' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-container>
</section>
