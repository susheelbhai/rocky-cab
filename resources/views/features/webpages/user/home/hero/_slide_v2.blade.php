{{-- v2 slide partial — split layout --}}
<div class="flex min-h-screen w-full">
    {{-- Left: Text --}}
    <div class="flex w-full flex-col justify-center bg-background px-8 py-20 md:w-1/2 md:px-16">
        <div class="max-w-lg">
            @if(!empty($slide['badge_text']))
                <div class="mb-6">
                    <span class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wider"
                          style="color: {{ $slide['badge_color'] ?? '#1e40af' }}; background-color: {{ $slide['badge_bg_color'] ?? '#eff6ff' }}">
                        {{ $slide['badge_text'] }}
                    </span>
                </div>
            @endif

            <h1 class="text-3xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl" style="color: {{ $slide['heading_color'] ?? '#1e293b' }}">
                {{ $slide['heading'] }}
            </h1>

            @if(!empty($slide['description']))
                <p class="mt-5 text-base leading-relaxed md:text-lg" style="color: {{ $slide['description_color'] ?? '#475569' }}">
                    {{ $slide['description'] }}
                </p>
            @endif

            @if(!empty($slide['button1_text']) || !empty($slide['button2_text']))
                <div class="mt-8 flex flex-wrap gap-3">
                    @if(!empty($slide['button1_text']))
                        <a href="{{ $slide['button1_url'] ?? '#' }}" target="{{ $slide['button1_target'] ?? '_self' }}" class="cursor-pointer">
                            <button class="cursor-pointer rounded-button px-6 py-3 text-sm font-bold uppercase tracking-wider transition {{ ($slide['button1_style'] ?? 'filled') === 'filled' ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border-2 border-primary text-primary hover:bg-primary hover:text-primary-foreground' }}">
                                {{ $slide['button1_text'] }}
                            </button>
                        </a>
                    @endif
                    @if(!empty($slide['button2_text']))
                        <a href="{{ $slide['button2_url'] ?? '#' }}" target="{{ $slide['button2_target'] ?? '_self' }}" class="cursor-pointer">
                            <button class="cursor-pointer rounded-button px-6 py-3 text-sm font-bold uppercase tracking-wider transition {{ ($slide['button2_style'] ?? 'outline') === 'filled' ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border-2 border-primary text-primary hover:bg-primary hover:text-primary-foreground' }}">
                                {{ $slide['button2_text'] }}
                            </button>
                        </a>
                    @endif
                </div>
            @endif

            @if(!empty($slide['features_json']))
                <div class="mt-10 flex flex-wrap gap-6 border-t border-border pt-6">
                    @foreach($slide['features_json'] as $item)
                        <div class="flex items-center gap-2">
                            @if(!empty($item['icon']))
                                <i class="{{ $item['icon'] }} text-primary"></i>
                            @endif
                            <span class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ $item['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Right: Image --}}
    <div class="relative hidden w-1/2 md:block">
        @include('features.webpages.user.home.hero._background_img', ['slide' => $slide, 'isLcp' => $isLcp ?? false])
        @if(!empty($slide['foreground_image']))
            <div class="absolute inset-0 flex items-center justify-center p-8">
                <img src="{{ $slide['foreground_image'] }}" alt="" class="max-h-full max-w-full object-contain drop-shadow-2xl">
            </div>
        @endif
    </div>
</div>
