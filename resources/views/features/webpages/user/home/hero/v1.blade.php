@if(!empty($heroSliders) && count($heroSliders) > 0)
    @if(count($heroSliders) === 1)
        {{-- Single static hero --}}
        @include('features.webpages.user.home.hero._slide', ['slide' => $heroSliders[0], 'isLcp' => true])
    @else
        {{-- Multi-slide carousel --}}
        <section x-data="{ current: 0, total: {{ count($heroSliders) }}, autoplay: null }"
                 x-init="autoplay = setInterval(() => { current = (current + 1) % total }, 5000)"
                 class="relative min-h-[calc(100vh-var(--header-height,0px))] overflow-hidden md:pt-32">

            @foreach($heroSliders as $i => $slide)
                <div x-show="current === {{ $i }}"
                     x-transition:enter="transition-opacity duration-700"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity duration-700"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    @include('features.webpages.user.home.hero._slide', ['slide' => $slide, 'isLcp' => $i === 0])
                </div>
            @endforeach

            {{-- Navigation Arrows --}}
            <button @click="current = (current - 1 + total) % total"
                    class="absolute left-4 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full bg-black/30 p-3 text-white backdrop-blur-sm transition hover:bg-black/50"
                    aria-label="Previous slide">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button @click="current = (current + 1) % total"
                    class="absolute right-4 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full bg-black/30 p-3 text-white backdrop-blur-sm transition hover:bg-black/50"
                    aria-label="Next slide">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </button>

            {{-- Dots --}}
            <div class="absolute bottom-6 left-1/2 z-20 flex -translate-x-1/2 gap-2">
                @foreach($heroSliders as $i => $slide)
                    <button @click="current = {{ $i }}"
                            :class="current === {{ $i }} ? 'bg-primary w-6' : 'bg-white/60'"
                            class="h-2.5 w-2.5 cursor-pointer rounded-full transition"
                            aria-label="Go to slide {{ $i + 1 }}"></button>
                @endforeach
            </div>
        </section>
    @endif
@else
    {{-- Fallback: original static hero when no DB slides exist --}}
    <section id="home" class="relative min-h-[calc(100vh-var(--header-height,0px))] overflow-hidden pt-28 md:pt-44">
        @if($data?->banner_image)
            <img
                src="{{ $data->banner_image }}"
                @if(!empty($heroFallbackSrcset))
                    srcset="{{ $heroFallbackSrcset }}"
                    sizes="100vw"
                @endif
                alt="{{ trim(strip_tags((string) ($data?->banner_heading ?? ''))) !== '' ? trim(strip_tags((string) $data->banner_heading)) : 'Hero' }}"
                width="1920"
                height="1080"
                loading="eager"
                decoding="async"
                class="absolute inset-0 h-full w-full object-cover"
            >
        @endif
        <x-container class="relative z-10 px-4">
            <div class="max-w-2xl">
                @if(!empty($heroData['badge']))
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-primary backdrop-blur-sm">
                        <span class="inline-block h-2 w-2 rounded-full bg-primary"></span>
                        {{ $heroData['badge'] }}
                    </div>
                @endif

                <h1 class="text-4xl leading-tight font-bold md:text-5xl lg:text-6xl text-foreground">
                    {!! $data?->banner_heading !!}
                </h1>

                <div class="mt-6 max-w-lg text-base leading-relaxed md:text-lg text-muted-foreground">
                    {!! $data?->banner_description !!}
                </div>

                @if(!empty($heroData['highlights']))
                    <div class="mt-10 grid grid-cols-2 gap-4 border-t border-border pt-6 md:grid-cols-4">
                        @foreach($heroData['highlights'] as $item)
                            <div>
                                <p class="h-6 w-6 text-primary">{!! $item['icon'] !!}</p>
                                <p class="text-xs text-muted-foreground">{{ $item['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </x-container>
    </section>
@endif
