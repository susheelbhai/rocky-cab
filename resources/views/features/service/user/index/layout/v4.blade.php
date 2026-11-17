{{-- Service Layout v4 — Row cards with CTA footer --}}
<section class="py-12 md:py-20">
    <x-container class="px-6 md:px-4">
        <x-pagination.wrapper :data="$data" :type="$paginationType" route="services">
            <div class="space-y-4">
                @foreach ($data as $idx => $service)
                    @include('features.service.user.index.card.index')
                @endforeach
            </div>
        </x-pagination.wrapper>
    </x-container>
</section>

<section class="border-t border-border bg-primary/5 py-12 md:py-16">
    <x-container class="px-6 md:px-4">
        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
            <div>
                <h3 class="text-2xl font-bold md:text-3xl">Need help deciding?</h3>
                <p class="mt-1 text-muted-foreground">Book a free consultation to discuss your needs.</p>
            </div>
            <a href="#appointment" class="cursor-pointer">
                <button class="cursor-pointer rounded-button bg-primary px-8 py-3.5 text-sm font-bold uppercase tracking-wider text-primary-foreground transition-all hover:bg-primary/90 hover:shadow-lg">
                    Book Appointment
                </button>
            </a>
        </div>
    </x-container>
</section>
