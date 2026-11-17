@if(!empty($statsData))
<section class="bg-muted/50 py-12 md:py-16">
    <x-container class="px-6 md:px-4">
        <div class="flex flex-wrap items-center justify-center gap-8 md:gap-16">
            @foreach($statsData as $stat)
            <div class="text-center">
                <p class="text-3xl font-black text-primary md:text-4xl">{{ $stat['value'] }}</p>
                <p class="mt-1 text-xs font-medium uppercase tracking-wider text-muted-foreground">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
