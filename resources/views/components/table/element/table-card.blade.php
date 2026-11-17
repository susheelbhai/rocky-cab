@props(['header' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'rounded-div border border-border bg-card text-card-foreground shadow-sm overflow-hidden']) }}>
    @if($header)
        <div class="px-4 py-3 border-b border-border">{{ $header }}</div>
    @endif
    {{ $slot }}
    @if($footer)
        <div class="px-4 py-3 border-t border-border">{{ $footer }}</div>
    @endif
</div>
