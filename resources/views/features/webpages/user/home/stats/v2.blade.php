@if(!empty($statsData))
<section class="border-y border-border bg-card py-10 md:py-14">
    <x-container class="px-6 md:px-4">
        <div class="grid grid-cols-2 gap-6 md:grid-cols-4 md:gap-8">
            @foreach($statsData as $stat)
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-div bg-primary/10">
                    <span class="h-5 w-5 text-primary">{!! $stat['icon'] !!}</span>
                </div>
                <div>
                    <p class="text-2xl font-bold text-foreground md:text-3xl">{{ $stat['value'] }}</p>
                    <p class="text-xs text-muted-foreground">{{ $stat['label'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
