@props(['title' => 'Blog', 'subtitle' => 'Knowledge, updates, and expert guidance for better communication health.'])

<section class="py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <h1 class="text-5xl font-black tracking-tight md:text-7xl">{{ $title }}</h1>
        <p class="mt-4 max-w-lg text-lg text-muted-foreground">{{ $subtitle }}</p>
    </x-container>
</section>
