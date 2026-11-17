@if($services->count() > 0)
<section id="services" class="bg-background py-16 md:py-24">
    <x-container class="px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-semibold tracking-wider text-primary uppercase">What We Offer</span>
            <h2 class="mt-2 text-3xl font-bold md:text-4xl lg:text-5xl">Our Services</h2>
            <p class="mx-auto mt-4 max-w-2xl text-muted-foreground">
                {{ config('app.service_subtitle', 'Tailored solutions designed around your needs.') }}
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $service)
                <a href="{{ $service->slug ? route('serviceDetail', $service->slug) : route('services') }}" class="group block cursor-pointer rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition hover:-translate-y-1 hover:shadow-lg">
                    @if($service->display_img)
                        <div class="mb-4 h-48 overflow-hidden rounded-div">
                            <img src="{{ $service->display_img }}" alt="{{ $service->title }}" width="640" height="384" loading="lazy" class="h-full w-full object-cover transition group-hover:scale-105">
                        </div>
                    @endif
                    <h3 class="mb-2 text-lg font-semibold text-foreground">{{ $service->title }}</h3>
                    @if($service->short_description)
                        <p class="text-sm leading-relaxed text-muted-foreground line-clamp-3">{{ $service->short_description }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    </x-container>
</section>
@endif
