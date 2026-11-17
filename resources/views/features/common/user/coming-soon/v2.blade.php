{{-- Split panel — title and countdown on one side, details on the other --}}
<div class="relative z-10 flex min-h-screen flex-col lg:flex-row">
    <div class="flex flex-1 flex-col justify-center px-8 py-16 lg:px-16">
        <h1 class="mb-10 bg-gradient-to-r from-white via-primary to-white bg-clip-text text-[clamp(2.75rem,7vw,5.5rem)] leading-none font-extrabold tracking-tighter text-transparent">
            {{ $heading }}
        </h1>
        @include('features.common.user.coming-soon._countdown', [
            'countdownClass' => 'mb-0 flex flex-wrap justify-start gap-4',
        ])
    </div>
    <div class="flex flex-1 flex-col justify-center border-t border-white/10 px-8 py-16 lg:border-t-0 lg:border-l lg:px-16">
        <div class="max-w-lg">
            @include('features.common.user.coming-soon._logo', [
                'logoClass' => 'mb-8 h-14 w-auto object-contain',
                'logoWrapClass' => 'mb-8',
            ])
            <span class="rounded-button mb-6 inline-block border border-white/12 bg-white/8 px-[18px] py-2 text-[13px] tracking-widest uppercase">
                {{ $badge }}
            </span>
            <p class="mb-10 text-base leading-relaxed text-muted-foreground sm:text-lg">
                {{ $subtitle }}
            </p>
            @include('features.common.user.coming-soon._notify-form', [
                'notifyClass' => 'mx-0 w-full max-w-lg',
            ])
            <span class="mt-9 block text-[13px] text-muted-foreground">{{ $copyright }}</span>
        </div>
    </div>
</div>
