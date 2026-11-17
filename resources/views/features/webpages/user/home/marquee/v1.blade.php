{{-- Marquee v1 — full-width horizontal scroll below header --}}
@if(isset($marqueeData) && count($marqueeData) > 0)
<section class="overflow-hidden bg-primary py-2">
    <div class="animate-marquee flex whitespace-nowrap" style="animation-duration: {{ $marqueeSpeed ?? 30 }}s;">
        @foreach([...$marqueeData, ...$marqueeData] as $item)
            <span class="mx-6 inline-flex items-center text-sm font-medium text-primary-foreground">
                @if($item['url'])
                    <a href="{{ $item['url'] }}" target="{{ $item['target'] }}" @if($item['target'] === '_blank') rel="noopener noreferrer" @endif class="cursor-pointer hover:underline">
                        {{ $item['text'] }}
                    </a>
                @else
                    <span>{{ $item['text'] }}</span>
                @endif
                <span class="ml-6 text-primary-foreground/50">&bull;</span>
            </span>
        @endforeach
    </div>
</section>
@endif
