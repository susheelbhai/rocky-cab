@php
    $textPosX = $slide['text_position_x'] ?? 'left';
    $textPosY = $slide['text_position_y'] ?? 'center';
    $textWidth = $slide['text_width'] ?? '50';
    $textAlign = $slide['text_alignment'] ?? 'left';
    $fgPosX = $slide['foreground_position_x'] ?? 'right';
    $fgPosY = $slide['foreground_position_y'] ?? 'center';
    $fgWidth = $slide['foreground_width'] ?? '40';

    $justifyMap = ['left' => 'justify-start', 'center' => 'justify-center', 'right' => 'justify-end'];
    $textAlignMap = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'];
    $fgXMap = ['left' => 'left-0', 'center' => 'left-1/2 -translate-x-1/2', 'right' => 'right-0'];
    $fgYMap = ['top' => 'top-0', 'center' => 'top-1/2 -translate-y-1/2', 'bottom' => 'bottom-0'];
    $slideDomId = 'hero-slide-'.(int) ($slide['id'] ?? 0);
    $cssColor = static function (?string $value, string $fallback): string {
        $value = trim((string) $value);

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1 ? $value : $fallback;
    };
    $cssPercent = static function (mixed $value, string $fallback): string {
        $raw = rtrim(trim((string) $value), '%');

        return preg_match('/^\d+(\.\d+)?$/', $raw) === 1 ? $raw.'%' : $fallback;
    };
    $cssLength = static function (mixed $value): ?string {
        $length = trim((string) $value);

        return preg_match('/^-?\d+(\.\d+)?(px|rem|em|%|vh|vw)$/', $length) === 1 ? $length : null;
    };
    $headingColor = $cssColor($slide['heading_color'] ?? null, '#1e293b');
    $descriptionColor = $cssColor($slide['description_color'] ?? null, '#475569');
    $badgeColor = $cssColor($slide['badge_color'] ?? null, '#1e40af');
    $badgeBg = $cssColor($slide['badge_bg_color'] ?? null, '#eff6ff');
    $copyWidth = $cssPercent($textWidth, '50%');
    $foregroundWidth = $cssPercent($fgWidth, '40%');
    $textOffsetX = $cssLength($slide['text_offset_x'] ?? null);
    $textOffsetY = $cssLength($slide['text_offset_y'] ?? null);
    $foregroundOffsetX = $cssLength($slide['foreground_offset_x'] ?? null);
    $foregroundOffsetY = $cssLength($slide['foreground_offset_y'] ?? null);
@endphp

<div id="{{ $slideDomId }}" class="relative flex min-h-[70svh] w-full pt-24 pb-10 md:min-h-[calc(100vh-var(--header-height,0px))] md:pt-0 md:pb-0">
    <style>
        #{{ $slideDomId }} .hero-slide-copy { max-width: {{ $copyWidth }}; @if($textOffsetX && $textPosX === 'left') margin-left: {{ $textOffsetX }}; @endif @if($textOffsetX && $textPosX === 'right') margin-right: {{ $textOffsetX }}; @endif @if($textOffsetY) margin-top: {{ $textOffsetY }}; @endif }
        #{{ $slideDomId }} .hero-slide-heading { color: {{ $headingColor }}; }
        #{{ $slideDomId }} .hero-slide-description { color: {{ $descriptionColor }}; }
        #{{ $slideDomId }} .hero-slide-badge { color: {{ $badgeColor }}; background-color: {{ $badgeBg }}; }
        #{{ $slideDomId }} .hero-slide-foreground { width: {{ $foregroundWidth }}; @if($foregroundOffsetX && $fgPosX === 'left') margin-left: {{ $foregroundOffsetX }}; @endif @if($foregroundOffsetX && $fgPosX === 'right') margin-right: {{ $foregroundOffsetX }}; @endif @if($foregroundOffsetY) margin-top: {{ $foregroundOffsetY }}; @endif }
        @if(!empty($slide['overlay_color']) && ($slide['overlay_opacity'] ?? 0) > 0)
            #{{ $slideDomId }} .hero-slide-overlay { background-color: {{ $cssColor($slide['overlay_color'], 'transparent') }}; opacity: {{ min(1, max(0, ((int) $slide['overlay_opacity']) / 100)) }}; }
        @endif
        @if(($slide['buttons_position'] ?? '') === 'custom')
            #{{ $slideDomId }} .hero-slide-buttons { @if($cssLength($slide['buttons_offset_x'] ?? null)) margin-left: {{ $cssLength($slide['buttons_offset_x']) }}; @endif @if($cssLength($slide['buttons_offset_y'] ?? null)) margin-top: {{ $cssLength($slide['buttons_offset_y']) }}; @endif }
        @endif
    </style>
    {{-- Background Image — real <img> so Lighthouse can discover LCP --}}
    @include('features.webpages.user.home.hero._background_img', ['slide' => $slide, 'isLcp' => $isLcp ?? false])

    {{-- Overlay --}}
    @if(!empty($slide['overlay_color']) && ($slide['overlay_opacity'] ?? 0) > 0)
        <div class="hero-slide-overlay absolute inset-0"></div>
    @endif

    {{-- Foreground Image --}}
    @if(!empty($slide['foreground_image']))
        <div class="hero-slide-foreground absolute {{ $fgXMap[$fgPosX] ?? 'right-0' }} {{ $fgYMap[$fgPosY] ?? 'top-1/2 -translate-y-1/2' }} z-[1] hidden md:block">
            <img src="{{ $slide['foreground_image'] }}" alt="" width="800" height="800" class="h-auto w-full object-contain">
        </div>
    @endif

    {{-- Text Content --}}
    <x-container @class([
        'relative z-[2] flex w-full px-6 md:px-4 md:min-h-[calc(100vh-var(--header-height,0px))]',
        $justifyMap[$textPosX] ?? 'justify-start',
        'items-start',
        'md:items-start' => ($textPosY ?? 'center') === 'top',
        'md:items-center' => ($textPosY ?? 'center') === 'center',
        'md:items-end' => ($textPosY ?? 'center') === 'bottom',
        'pt-[var(--slide-pt,0px)]',
    ])>
        <div class="hero-slide-copy flex w-full flex-col max-lg:!max-w-full {{ $textAlignMap[$textAlign] ?? 'text-left' }}">

            {{-- Badge --}}
            @if(!empty($slide['badge_text']))
                <div class="mb-5 self-start">
                    <span class="hero-slide-badge inline-flex w-fit max-w-full items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wide shadow-sm backdrop-blur-sm md:gap-2 md:px-4 md:text-[11px] md:font-bold md:tracking-widest">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400 md:h-2 md:w-2"></span>
                        {{ $slide['badge_text'] }}
                    </span>
                </div>
            @endif

            {{-- Heading --}}
            <h1 class="hero-slide-heading max-md:max-w-[75%] text-3xl leading-tight font-bold md:max-w-[70%] md:text-5xl lg:max-w-none lg:text-6xl">
                {{ $slide['heading'] }}
            </h1>

            {{-- Description --}}
            @if(!empty($slide['description']))
                <p class="hero-slide-description mt-6 max-w-md max-md:!max-w-[75%] text-base leading-relaxed md:!max-w-[70%] md:text-lg lg:!max-w-md">
                    {{ $slide['description'] }}
                </p>
            @endif

            {{-- Buttons --}}
            @if(!empty($slide['button1_text']) || !empty($slide['button2_text']))
                <div class="hero-slide-buttons mt-8 flex w-full flex-wrap gap-4">

                    @if(!empty($slide['button1_text']))
                        <a href="{{ $slide['button1_url'] ?? '#' }}" target="{{ $slide['button1_target'] ?? '_self' }}" class="inline-flex cursor-pointer">
                            <button class="cursor-pointer inline-flex min-h-11 items-center justify-center rounded-button px-6 py-3 font-semibold transition {{ ($slide['button1_style'] ?? 'filled') === 'filled' ? 'bg-primary text-primary-foreground hover:bg-primary/80' : 'border border-primary text-primary hover:bg-primary hover:text-primary-foreground' }}">
                                {{ $slide['button1_text'] }}
                            </button>
                        </a>
                    @endif

                    @if(!empty($slide['button2_text']))
                        <a href="{{ $slide['button2_url'] ?? '#' }}" target="{{ $slide['button2_target'] ?? '_self' }}" class="inline-flex cursor-pointer">
                            <button class="cursor-pointer inline-flex min-h-11 items-center justify-center rounded-button px-6 py-3 font-semibold transition {{ ($slide['button2_style'] ?? 'outline') === 'filled' ? 'bg-primary text-primary-foreground hover:bg-primary/80' : 'border border-primary text-primary hover:bg-primary hover:text-primary-foreground' }}">
                                {{ $slide['button2_text'] }}
                            </button>
                        </a>
                    @endif
                </div>
            @endif

            {{-- Feature Highlights --}}
            @if(!empty($slide['features_json']))
                <div class="mt-10 border-t border-border/50 pt-6">
                    <div class="grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-4">
                        @foreach($slide['features_json'] as $item)
                            <div class="flex flex-col items-center gap-2 text-center">
                                @if(!empty($item['icon']))
                                    <div class="inline-flex items-center justify-center rounded-div bg-primary/20 p-3">
                                        <i class="{{ $item['icon'] }} text-3xl text-primary-foreground"></i>
                                    </div>
                                @endif
                                <span class="text-xs font-semibold uppercase tracking-wider text-foreground">
                                    {{ $item['label'] ?? '' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </x-container>
</div>
