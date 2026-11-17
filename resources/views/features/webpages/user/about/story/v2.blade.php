{{-- About Story v2 — Timeline cards with colored borders --}}
<section class="relative py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-4xl">
            <div class="mb-8 text-center">
                <span class="text-sm font-semibold uppercase tracking-wider text-primary">Who We Are</span>
                <h2 class="mt-3 text-3xl font-bold md:text-4xl">Our Story</h2>
            </div>

            <div class="grid gap-8 md:grid-cols-2">
                <div class="relative rounded-div border-l-4 border-primary bg-card p-6 shadow-sm ring-1 ring-border md:p-8">
                    <div class="absolute -left-3 top-6 h-5 w-5 rounded-full border-4 border-primary bg-background"></div>
                    <div class="prose prose-sm max-w-none text-muted-foreground md:prose-base prose-p:mb-3">
                        {!! $data->para1 !!}
                    </div>
                </div>

                <div class="relative rounded-div border-l-4 border-accent bg-card p-6 shadow-sm ring-1 ring-border md:p-8">
                    <div class="absolute -left-3 top-6 h-5 w-5 rounded-full border-4 border-accent bg-background"></div>
                    <div class="prose prose-sm max-w-none text-muted-foreground md:prose-base prose-p:mb-3">
                        {!! $data->para2 !!}
                    </div>
                </div>
            </div>
        </div>
    </x-container>
</section>
