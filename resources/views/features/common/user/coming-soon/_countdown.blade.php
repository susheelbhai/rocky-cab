@php
    $isStrip = ($countdownVariant ?? 'default') === 'strip';
    $countdownClass = $countdownClass ?? ($isStrip
        ? 'grid w-full grid-cols-2 border-t border-white/10 md:grid-cols-4'
        : 'mb-11 flex flex-wrap justify-center gap-4');
    $unitBoxBase = $isStrip
        ? 'px-4 py-5 md:px-6 md:py-8'
        : 'rounded-div min-w-[75px] border border-white/10 bg-white/5 px-2.5 py-3.5 backdrop-blur-md sm:min-w-[95px] sm:px-4 sm:py-[18px]';
    $unitValueClass = $isStrip
        ? 'block text-[clamp(2.25rem,7vw,4.75rem)] leading-none font-extrabold tracking-tighter'
        : 'block text-[25px] font-bold sm:text-[32px]';
@endphp
<div class="{{ $countdownClass }}">
    <div class="{{ $unitBoxBase }} {{ $isStrip ? 'max-md:border-r max-md:border-b max-md:border-white/10 md:border-r md:border-white/10' : '' }}">
        <span class="{{ $unitValueClass }}" x-text="days">00</span>
        <span class="mt-1.5 block text-[11px] uppercase tracking-widest text-muted-foreground">Days</span>
    </div>
    <div class="{{ $unitBoxBase }} {{ $isStrip ? 'max-md:border-b max-md:border-white/10 md:border-r md:border-white/10' : '' }}">
        <span class="{{ $unitValueClass }}" x-text="hours">00</span>
        <span class="mt-1.5 block text-[11px] uppercase tracking-widest text-muted-foreground">Hours</span>
    </div>
    <div class="{{ $unitBoxBase }} {{ $isStrip ? 'max-md:border-r max-md:border-white/10 md:border-r md:border-white/10' : '' }}">
        <span class="{{ $unitValueClass }}" x-text="minutes">00</span>
        <span class="mt-1.5 block text-[11px] uppercase tracking-widest text-muted-foreground">Minutes</span>
    </div>
    <div class="{{ $unitBoxBase }}">
        <span class="{{ $unitValueClass }}" x-text="seconds">00</span>
        <span class="mt-1.5 block text-[11px] uppercase tracking-widest text-muted-foreground">Seconds</span>
    </div>
</div>
