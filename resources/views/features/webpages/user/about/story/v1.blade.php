{{-- About Story v1 — Editorial layout with drop cap --}}
<section class="py-12 md:py-32 relative">
    <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(circle, currentColor 1px, transparent 1px); background-size: 40px 40px"></div>

    <x-container class="relative px-6 md:px-4">
        <div class="flex items-center gap-4 mb-8 md:mb-16">
            <div class="h-px flex-1 bg-border"></div>
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-muted-foreground">Our Story</span>
            <div class="h-px flex-1 bg-border"></div>
        </div>

        <div class="grid md:grid-cols-12 gap-8 md:gap-12">
            <div class="hidden md:flex md:col-span-2 items-start justify-center">
                <span class="text-[180px] font-black leading-none text-primary/10 select-none">&ldquo;</span>
            </div>

            <div class="md:col-span-5">
                <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed md:prose-lg prose-strong:text-foreground">
                    {!! $data->para1 !!}
                </div>
            </div>

            <div class="md:col-span-5 md:pt-12">
                <div class="prose max-w-none text-muted-foreground prose-p:mb-5 prose-p:leading-relaxed">
                    {!! $data->para2 !!}
                </div>
            </div>
        </div>
    </x-container>
</section>
