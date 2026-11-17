@if(!empty($clients) && count($clients) > 0)
<section class="bg-muted/30 py-10 md:py-14">
    <x-container class="px-6 md:px-4">
        <p class="mb-6 text-center text-xs font-bold uppercase tracking-widest text-muted-foreground">Brands We Work With</p>
        <div class="flex flex-wrap items-center justify-center gap-8 md:gap-12">
            @foreach($clients as $logo)
                <a href="{{ $logo->url }}" target="_blank" class="cursor-pointer opacity-60 transition hover:opacity-100">
                    <img src="{{ $logo->logo }}" alt="{{ $logo->name }}" class="h-8 w-auto object-contain grayscale transition hover:grayscale-0 md:h-10" />
                </a>
            @endforeach
        </div>
    </x-container>
</section>
@endif
