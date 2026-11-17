@if(!empty($services) && count($services) > 0)
<section id="services" class="bg-primary py-20 text-primary-foreground md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-primary-foreground/60">Our Services</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">What We Offer</h2>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $service)
                <div class="rounded-div bg-primary-foreground/10 p-6 backdrop-blur-sm transition hover:bg-primary-foreground/15">
                    @if($service->display_img)
                        <img src="{{ $service->display_img }}" alt="{{ $service->title }}" class="mb-4 h-12 w-12 rounded-div object-cover" />
                    @endif
                    <h3 class="text-lg font-bold">{{ $service->title }}</h3>
                    <p class="mt-2 text-sm text-primary-foreground/70 line-clamp-3">{{ $service->short_description ?? $service->desc }}</p>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
