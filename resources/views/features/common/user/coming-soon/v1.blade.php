{{-- Centered atmospheric splash --}}
<div class="relative z-10 flex min-h-screen items-center justify-center px-4">
    <main class="w-[90%] max-w-[850px] py-10 text-center sm:py-[60px]">
        @include('features.common.user.coming-soon._logo', [
            'logoClass' => 'mx-auto mb-8 h-14 w-auto object-contain',
            'logoWrapClass' => 'mx-auto mb-8',
        ])
        <span class="rounded-button mb-6 inline-block border border-white/12 bg-white/8 px-[18px] py-2 text-[13px] tracking-widest uppercase">
            {{ $badge }}
        </span>
        <h1 class="mb-6 bg-gradient-to-r from-white via-primary to-white bg-clip-text text-[clamp(3rem,8vw,5.625rem)] leading-none font-extrabold tracking-tighter text-transparent">
            {{ $heading }}
        </h1>
        <p class="mx-auto mb-10 max-w-[600px] text-base leading-relaxed text-muted-foreground sm:text-lg">
            {{ $subtitle }}
        </p>
        @include('features.common.user.coming-soon._countdown')
        @include('features.common.user.coming-soon._notify-form')
        <span class="mt-9 block text-[13px] text-muted-foreground">{{ $copyright }}</span>
    </main>
</div>
