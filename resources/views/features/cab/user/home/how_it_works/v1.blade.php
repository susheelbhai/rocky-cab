{{-- Cab home / how_it_works — v1: numbered steps joined by a connector line on desktop, stacked on mobile. Expects $data = list of {title, description} --}}
<section id="how-it-works" class="bg-background2 py-16 md:py-24">
    <x-container>
        <div class="mb-12 text-center">
            <span class="text-sm font-semibold tracking-wider text-primary uppercase">Simple booking</span>
            <h2 class="mt-2 text-3xl font-bold text-foreground md:text-4xl">How It Works</h2>
        </div>
        <div class="relative grid gap-10 md:grid-cols-3 md:gap-6">
            <div class="absolute top-7 right-[16%] left-[16%] hidden h-0.5 bg-border md:block" aria-hidden="true"></div>
            @foreach ($data as $step)
                <div class="relative flex flex-col items-center text-center">
                    <div class="relative z-10 flex h-14 w-14 items-center justify-center rounded-full bg-primary text-xl font-bold text-primary-foreground ring-8 ring-background2">{{ $loop->iteration }}</div>
                    <h3 class="mt-5 text-lg font-semibold text-foreground">{{ $step['title'] }}</h3>
                    <p class="mt-2 max-w-xs text-sm leading-relaxed text-muted-foreground">{{ $step['description'] }}</p>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
