@if(!empty($services) && count($services) > 0)
<section id="services" class="bg-background py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Our Services</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">How We Help</h2>
        </div>

        <div class="mx-auto max-w-4xl space-y-4">
            @foreach($services as $service)
                <div class="group flex overflow-hidden rounded-div border border-border bg-card transition-all hover:border-primary/30 hover:shadow-lg">
                    <div class="w-1.5 shrink-0 bg-primary/20 transition-colors group-hover:bg-primary"></div>
                    <div class="flex flex-1 items-center gap-4 p-5 md:gap-6 md:p-6">
                        @if($service->display_img)
                            <div class="hidden h-14 w-14 shrink-0 overflow-hidden rounded-div sm:block">
                                <img src="{{ $service->display_img }}" alt="{{ $service->title }}" class="h-full w-full object-cover" />
                            </div>
                        @endif
                        <div class="flex-1">
                            <h3 class="text-base font-bold transition-colors group-hover:text-primary md:text-lg">{{ $service->title }}</h3>
                            <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">{{ $service->short_description ?? $service->desc }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
