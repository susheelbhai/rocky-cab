{{-- v3 slide partial — centered text over full-bleed image --}}
<div class="relative flex min-h-screen w-full items-center justify-center">
    {{-- Background --}}
    @include('features.webpages.user.home.hero._background_img', ['slide' => $slide, 'isLcp' => $isLcp ?? false])

    {{-- Dark overlay --}}
    <div class="absolute inset-0" style="background-color: {{ $slide['overlay_color'] ?? 'rgba(0,0,0,0.4)' }}; opacity: {{ ($slide['overlay_opacity'] ?? 40) > 0 ? ($slide['overlay_opacity'] ?? 40) / 100 : 0.4 }}"></div>

    {{-- Decorative blobs --}}
    <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
    <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-accent/10 blur-3xl"></div>

    {{-- Content --}}
    <x-container class="relative z-10 px-6 text-center md:px-4">
        <div class="mx-auto max-w-3xl">
            @if(!empty($slide['badge_text']))
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-5 py-2 backdrop-blur-sm">
                    <span class="h-2 w-2 rounded-full bg-primary"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-white">{{ $slide['badge_text'] }}</span>
                </div>
            @endif

            <h1 class="text-4xl font-black leading-tight text-white md:text-6xl lg:text-7xl">
                {{ $slide['heading'] }}
            </h1>

            @if(!empty($slide['description']))
                <p class="mx-auto mt-6 max-w-xl text-base leading-relaxed text-white/80 md:text-lg">
                    {{ $slide['description'] }}
                </p>
            @endif

            @if(!empty($slide['button1_text']) || !empty($slide['button2_text']))
                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    @if(!empty($slide['button1_text']))
                        <a href="{{ $slide['button1_url'] ?? '#' }}" target="{{ $slide['button1_target'] ?? '_self' }}" class="cursor-pointer">
                            <button class="cursor-pointer rounded-button px-8 py-3.5 text-sm font-bold uppercase tracking-wider transition {{ ($slide['button1_style'] ?? 'filled') === 'filled' ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/30 hover:bg-primary/90' : 'border-2 border-white text-white hover:bg-white hover:text-black' }}">
                                {{ $slide['button1_text'] }}
                            </button>
                        </a>
                    @endif
                    @if(!empty($slide['button2_text']))
                        <a href="{{ $slide['button2_url'] ?? '#' }}" target="{{ $slide['button2_target'] ?? '_self' }}" class="cursor-pointer">
                            <button class="cursor-pointer rounded-button px-8 py-3.5 text-sm font-bold uppercase tracking-wider transition {{ ($slide['button2_style'] ?? 'outline') === 'filled' ? 'bg-white text-black hover:bg-white/90' : 'border-2 border-white/60 text-white hover:border-white hover:bg-white/10' }}">
                                {{ $slide['button2_text'] }}
                            </button>
                        </a>
                    @endif
                </div>
            @endif

            @if(!empty($slide['features_json']))
                <div class="mt-12 flex flex-wrap justify-center gap-8">
                    @foreach($slide['features_json'] as $item)
                        <div class="flex flex-col items-center gap-1">
                            @if(!empty($item['icon']))
                                <i class="{{ $item['icon'] }} text-white text-lg"></i>
                            @endif
                            <span class="text-xs font-bold uppercase tracking-widest text-white/70">{{ $item['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </x-container>

    {{-- Foreground image --}}
    @if(!empty($slide['foreground_image']))
        <div class="absolute bottom-0 right-0 z-[1] hidden w-1/3 md:block">
            <img src="{{ $slide['foreground_image'] }}" alt="" class="w-full object-contain opacity-80">
        </div>
    @endif
</div>
