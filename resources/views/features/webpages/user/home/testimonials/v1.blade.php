@if($testimonials->count() > 0)
<section id="testimonials" class="bg-background py-20 md:py-28">
    <x-container class="px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-semibold tracking-wider text-primary uppercase">Rider Stories</span>
            <h2 class="mt-2 text-3xl font-bold md:text-4xl lg:text-5xl">What Our Riders Say</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($testimonials as $testimonial)
                <div class="rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition hover:shadow-md">
                    <p class="mb-4 text-2xl text-primary/40">❝</p>
                    <p class="mb-4 text-sm leading-relaxed text-muted-foreground">
                        "{{ $testimonial->message }}"
                    </p>
                    <div class="flex items-center gap-3 border-t border-border pt-4">
                        @if($testimonial->image)
                            <img src="{{ $testimonial->image }}" alt="{{ $testimonial->name }}" width="40" height="40" class="h-10 w-10 rounded-full object-cover">
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-foreground">{{ $testimonial->name }}</p>
                            @if($testimonial->designation)
                                <p class="text-xs text-muted-foreground">{{ $testimonial->designation }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
