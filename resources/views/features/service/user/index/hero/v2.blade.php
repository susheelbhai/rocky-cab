{{-- Service Hero v2 — Muted background centered text --}}
<section class="relative overflow-hidden bg-muted/50 py-20 md:py-28">
    <div class="absolute inset-0 opacity-5"
        @if(!empty($bannerImage)) style="background-image: url('{{ $bannerImage }}'); background-size: cover; background-position: center;" @endif
    ></div>
    <x-container class="relative px-6 md:px-4">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Services</span>
            <h1 class="mt-4 text-4xl font-black tracking-tight md:text-6xl">
                What We <span class="text-primary">Do</span>
            </h1>
            <p class="mt-4 text-lg text-muted-foreground">
                Each service is crafted with care, designed to deliver real results.
            </p>
        </div>
    </x-container>
</section>
