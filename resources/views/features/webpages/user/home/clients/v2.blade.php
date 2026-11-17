@if(!empty($clients) && count($clients) > 0)
<section class="bg-background py-14 md:py-20">
    <x-container class="px-6 md:px-4">
        <div class="mb-8 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Trusted By</span>
            <h2 class="mt-2 text-2xl font-bold md:text-3xl">Our Partners</h2>
        </div>
        <div class="grid grid-cols-3 gap-6 md:grid-cols-5 lg:grid-cols-6">
            @foreach($clients as $logo)
                <a href="{{ $logo->url }}" target="_blank" class="cursor-pointer flex items-center justify-center rounded-div border border-border bg-card p-4 transition hover:shadow-md">
                    <img src="{{ $logo->logo }}" alt="{{ $logo->name }}" class="h-10 w-auto object-contain" />
                </a>
            @endforeach
        </div>
    </x-container>
</section>
@endif
