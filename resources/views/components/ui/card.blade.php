@props(['header' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'rounded-div border border-border bg-card text-card-foreground shadow-sm']) }}>
    @if($header)
        <div class="p-4 border-b border-border">
            {{ $header }}
        </div>
    @endif

    <div class="p-4">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="p-4 border-t border-border">
            {{ $footer }}
        </div>
    @endif
</div>
