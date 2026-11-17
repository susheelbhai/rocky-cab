{{-- Hero v2 — Split layout: text left with solid bg, image right --}}
@if(!empty($heroSliders) && count($heroSliders) > 0)
    @if(count($heroSliders) === 1)
        @include('features.webpages.user.home.hero._slide_v2', ['slide' => $heroSliders[0], 'isLcp' => true])
    @else
        <section x-data="{ current: 0, total: {{ count($heroSliders) }} }"
                 x-init="setInterval(() => { current = (current + 1) % total }, 5000)"
                 class="relative min-h-screen overflow-hidden">

            @foreach($heroSliders as $i => $slide)
                <div x-show="current === {{ $i }}"
                     x-transition:enter="transition-all duration-700"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition-all duration-700"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-4"
                     class="absolute inset-0">
                    @include('features.webpages.user.home.hero._slide_v2', ['slide' => $slide, 'isLcp' => $i === 0])
                </div>
            @endforeach

            {{-- Navigation --}}
            <div class="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 items-center gap-4">
                <button @click="current = (current - 1 + total) % total" class="cursor-pointer rounded-full bg-primary/20 p-2 text-primary" aria-label="Previous">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                @foreach($heroSliders as $i => $slide)
                    <button @click="current = {{ $i }}" :class="current === {{ $i }} ? 'w-8 bg-primary' : 'w-2 bg-gray-400'" class="h-2 cursor-pointer rounded-full transition-all" aria-label="Slide {{ $i + 1 }}"></button>
                @endforeach
                <button @click="current = (current + 1) % total" class="cursor-pointer rounded-full bg-primary/20 p-2 text-primary" aria-label="Next">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </section>
    @endif
@else
    {{-- Fallback --}}
    <section class="relative flex min-h-screen overflow-hidden">
        <div class="flex w-full flex-col justify-center bg-background px-8 py-20 md:w-1/2 md:px-16">
            <h1 class="text-4xl font-black leading-tight md:text-6xl text-foreground">{!! $data?->banner_heading !!}</h1>
            <div class="mt-6 max-w-md text-muted-foreground">{!! $data?->banner_description !!}</div>
        </div>
        @if($data?->banner_image)
            <div class="relative hidden w-1/2 md:block">
                <img src="{{ $data->banner_image }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            </div>
        @endif
    </section>
@endif
