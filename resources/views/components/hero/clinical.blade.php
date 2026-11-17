@props(['label' => 'Blog', 'title' => 'Knowledge &', 'titleHighlight' => 'Insights', 'subtitle' => 'Read our latest articles, insights, and updates.'])

<section class="border-b border-border bg-card py-16 md:py-24">
    <x-container class="px-6 md:px-4">
        <div class="grid items-end gap-8 md:grid-cols-2">
            <div>
                <div class="mb-4 flex items-center gap-3">
                    <div class="h-1 w-10 rounded-full bg-primary"></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary">{{ $label }}</span>
                </div>
                <h1 class="text-4xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl">
                    {{ $title }}
                    <span class="text-primary"> {{ $titleHighlight }}</span>
                </h1>
            </div>
            <div>
                <p class="max-w-md text-base leading-relaxed text-muted-foreground md:text-lg">{{ $subtitle }}</p>
            </div>
        </div>
    </x-container>
</section>
