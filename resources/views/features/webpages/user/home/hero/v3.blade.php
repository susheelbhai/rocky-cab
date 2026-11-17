{{-- Hero v3 — Centered text over full-bleed image with dark overlay --}}
@if(!empty($heroSliders) && count($heroSliders) > 0)
    @if(count($heroSliders) === 1)
        @include('features.webpages.user.home.hero._slide_v3', ['slide' => $heroSliders[0], 'isLcp' => true])
    @else
        <section x-data="{ current: 0, total: {{ count($heroSliders) }} }"
                 x-init="setInterval(() => { current = (current + 1) % total }, 6000)"
                 class="relative min-h-screen overflow-hidden">

            @foreach($heroSliders as $i => $slide)
                <div x-show="current === {{ $i }}"
                     x-transition:enter="transition-all duration-1000"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition-all duration-1000"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute inset-0">
                    @include('features.webpages.user.home.hero._slide_v3', ['slide' => $slide, 'isLcp' => $i === 0])
                </div>
            @endforeach

            {{-- Arrows --}}
            <button @click="current = (current - 1 + total) % total" class="absolute left-6 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full border border-white/30 bg-white/10 p-3 text-white backdrop-blur-md transition hover:bg-white/20" aria-label="Previous">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button @click="current = (current + 1) % total" class="absolute right-6 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full border border-white/30 bg-white/10 p-3 text-white backdrop-blur-md transition hover:bg-white/20" aria-label="Next">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </button>

            {{-- Progress bar --}}
            <div class="absolute bottom-0 left-0 z-20 flex w-full">
                @foreach($heroSliders as $i => $slide)
                    <button @click="current = {{ $i }}" :class="current === {{ $i }} ? 'bg-primary' : 'bg-white/20'" class="h-1 cursor-pointer flex-1 transition-all duration-300" aria-label="Slide {{ $i + 1 }}"></button>
                @endforeach
            </div>
        </section>
    @endif
@else
    {{-- Fallback --}}
    <section class="relative flex min-h-screen items-center justify-center overflow-hidden">
        @if($data?->banner_image)
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $data->banner_image }}')"></div>
        @endif
        <div class="absolute inset-0 bg-black/40"></div>
        <x-container class="relative z-10 px-6 text-center">
            <h1 class="text-4xl font-black text-white md:text-6xl">{!! $data?->banner_heading !!}</h1>
            <div class="mx-auto mt-6 max-w-lg text-white/80">{!! $data?->banner_description !!}</div>
        </x-container>
    </section>
@endif
