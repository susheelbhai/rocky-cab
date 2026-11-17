{{-- Full-bleed poster: huge type, countdown strip along the bottom --}}
<div class="relative z-10 flex min-h-screen flex-col px-5 py-6 md:px-10 md:py-8">
    <header class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
        <div class="flex flex-col items-start gap-4">
            @include('features.common.user.coming-soon._logo', [
                'logoClass' => 'h-10 w-auto object-contain md:h-12',
            ])
            <span class="rounded-button inline-block w-fit border border-white/12 bg-white/8 px-[18px] py-2 text-[13px] tracking-widest uppercase">
                {{ $badge }}
            </span>
        </div>
        @include('features.common.user.coming-soon._notify-form', [
            'notifyClass' => 'mx-0 w-full max-w-lg sm:max-w-md',
        ])
    </header>
    <div class="flex min-h-0 flex-1 flex-col justify-end py-10 md:py-14">
        <span class="mb-3 block text-sm tracking-[0.3em] text-muted-foreground uppercase">
            {{ $appName }}
        </span>
        <h1 class="max-w-[96vw] text-left text-[clamp(4.5rem,18vw,13rem)] leading-[0.8] font-extrabold tracking-tighter uppercase">
            {{ $heading }}
        </h1>
        <p class="mt-6 max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg">
            {{ $subtitle }}
        </p>
    </div>
    @include('features.common.user.coming-soon._countdown', [
        'countdownVariant' => 'strip',
    ])
    <span class="mt-4 block text-[13px] text-muted-foreground">{{ $copyright }}</span>
</div>
