@if($testimonials->count() > 0)
<section id="testimonials" class="bg-primary py-20 text-primary-foreground md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-primary-foreground/60">Testimonials</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">Voices of Trust</h2>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($testimonials as $testimonial)
                <div class="relative rounded-div bg-primary-foreground/10 p-6 backdrop-blur-sm">
                    {{-- Quote icon --}}
                    <svg class="mb-3 h-6 w-6 text-primary-foreground/30" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
                    <p class="text-sm leading-relaxed text-primary-foreground/80 md:text-base">{{ $testimonial->message }}</p>
                    <div class="mt-5 flex items-center gap-3 border-t border-primary-foreground/10 pt-4">
                        @if($testimonial->image)
                            <img src="{{ $testimonial->image }}" alt="{{ $testimonial->name }}" class="h-10 w-10 rounded-full object-cover" />
                        @endif
                        <div>
                            <p class="text-sm font-bold">{{ $testimonial->name }}</p>
                            <p class="text-xs text-primary-foreground/60">{{ $testimonial->designation }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
