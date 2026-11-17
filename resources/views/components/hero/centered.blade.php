@props(['label' => 'Blog', 'title' => 'Latest Articles', 'subtitle' => 'Read our latest articles, insights, and updates.'])

<section class="border-b border-border py-16 md:py-24">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">{{ $label }}</span>
            <h1 class="mt-3 text-4xl font-black tracking-tight md:text-6xl">{{ $title }}</h1>
            <p class="mt-4 text-lg text-muted-foreground">{{ $subtitle }}</p>
        </div>
    </x-container>
</section>
