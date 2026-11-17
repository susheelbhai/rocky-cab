@if(!empty($whyUsCards))
<section class="bg-background2 py-14 md:py-20">
    <x-container class="px-4">
        <div class="mb-10 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Why Choose Us</span>
            <h2 class="mt-2 text-2xl font-bold md:text-3xl">What Sets Us Apart</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($whyUsCards as $card)
            <div class="rounded-div bg-card p-6 text-center ring-1 ring-border transition hover:shadow-lg">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary/10">
                    <span class="h-7 w-7 text-primary">{!! $card['icon'] !!}</span>
                </div>
                <h3 class="mb-2 text-lg font-semibold text-foreground">{{ $card['title'] }}</h3>
                <p class="text-sm text-muted-foreground">{{ $card['description'] }}</p>
            </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
