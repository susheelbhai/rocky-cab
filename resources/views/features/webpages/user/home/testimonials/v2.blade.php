@if($testimonials->count() > 0)
<section id="testimonials" class="bg-background py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Testimonials</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">What People Say About Us</h2>
        </div>

        <div class="mx-auto max-w-4xl space-y-6">
            @foreach($testimonials as $testimonial)
                <div class="flex gap-5 rounded-div border border-border bg-card p-6 shadow-sm transition hover:shadow-md md:p-8">
                    <div class="shrink-0">
                        @if($testimonial->image)
                            <img
                                src="{{ $testimonial->image }}"
                                alt="{{ $testimonial->name }}"
                                class="h-14 w-14 rounded-full object-cover ring-2 ring-primary/20"
                            />
                        @endif
                    </div>
                    <div>
                        <p class="text-sm leading-relaxed text-muted-foreground md:text-base">&ldquo;{{ $testimonial->message }}&rdquo;</p>
                        <div class="mt-3">
                            <p class="text-sm font-bold text-foreground">{{ $testimonial->name }}</p>
                            <p class="text-xs text-primary">{{ $testimonial->designation }}{{ $testimonial->organisation ? ', ' . $testimonial->organisation : '' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
