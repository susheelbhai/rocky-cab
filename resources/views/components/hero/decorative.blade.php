@props(['title' => 'Our Blog', 'subtitle' => 'Stay updated with expert tips, research, and stories about communication health.'])

<section class="relative overflow-hidden py-20 md:py-32">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
        <div class="h-96 w-96 rounded-full bg-primary/5 blur-3xl"></div>
    </div>
    <x-container class="relative px-6 md:px-4">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-4xl font-black tracking-tight md:text-6xl">{{ $title }}</h1>
            <p class="mt-5 text-lg text-muted-foreground">{{ $subtitle }}</p>
        </div>
    </x-container>
</section>
