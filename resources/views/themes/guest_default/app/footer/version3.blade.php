{{-- Version 3 — Minimal 2-row (logo + links top, copyright + social bottom) --}}
@php
    $socialLinks = $footerData['socialLinks'] ?? [];
    $navLinks = collect($footerData['links'] ?? [])->flatMap(fn ($g) => $g['items'])->all();
@endphp

<footer class="bg-footer text-footer-foreground">
    <div class="mx-auto w-full max-w-7xl px-4 py-8">
        {{-- Row 1: Logo + Links --}}
        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
            <a href="{{ route('home') }}" class="cursor-pointer">
                @if(config('app.light_logo'))
                    <img src="{{ asset(config('app.light_logo')) }}" alt="{{ config('app.name') }}" class="h-8 w-auto" />
                @else
                    <span class="text-lg font-bold text-footer-foreground">{{ config('app.name') }}</span>
                @endif
            </a>

            <nav class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                @foreach($navLinks as $link)
                    <a href="{{ $link['url'] }}" class="cursor-pointer text-muted-foreground transition-colors hover:text-footer-foreground">{{ $link['name'] }}</a>
                @endforeach
            </nav>
        </div>

        {{-- Separator --}}
        <div class="my-6 border-t border-border"></div>

        {{-- Row 2: Copyright + Social --}}
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <div class="text-xs text-muted-foreground">
                {{ $footerData['copyright'] ?? '' }} · {{ $footerData['developed_by'] ?? '' }}
                <a href="{{ $footerData['developed_by_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="cursor-pointer hover:underline hover:text-primary">{{ $footerData['developed_by_name'] ?? '' }}</a>
            </div>

            <div class="flex items-center gap-3">
                @foreach($socialLinks as $social)
                    <a href="{{ data_get($social, 'url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="{{ data_get($social, 'name') }}" class="cursor-pointer text-muted-foreground transition-colors hover:text-primary">
                        <i class="fa-brands {{ data_get($social, 'icon') }} text-[14px]" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
