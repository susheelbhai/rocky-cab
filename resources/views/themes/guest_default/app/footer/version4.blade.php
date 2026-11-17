{{-- Version 4 — Centered single-column (logo, tagline, links, contact, social, copyright stacked) --}}
@php
    $socialLinks = $footerData['socialLinks'] ?? [];
    $navLinks = collect($footerData['links'] ?? [])->flatMap(fn ($g) => $g['items'])->all();
@endphp

<footer class="bg-footer text-footer-foreground">
    <div class="h-px w-full bg-border"></div>

    <div class="mx-auto w-full max-w-7xl px-4 py-12">
        <div class="flex flex-col items-center space-y-8 text-center">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="cursor-pointer">
                @if(config('app.light_logo'))
                    <img src="{{ asset(config('app.light_logo')) }}" alt="{{ config('app.name') }}" class="h-12 w-auto" />
                @else
                    <span class="text-2xl font-bold text-footer-foreground">{{ config('app.name') }}</span>
                @endif
            </a>

            {{-- Tagline --}}
            @if(config('app.tagline'))
                <p class="max-w-md text-sm leading-relaxed text-muted-foreground">{{ config('app.tagline') }}</p>
            @endif

            {{-- Links --}}
            <nav class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                @foreach($navLinks as $link)
                    <a href="{{ $link['url'] }}" class="cursor-pointer text-muted-foreground transition-colors hover:text-primary">{{ $link['name'] }}</a>
                @endforeach
            </nav>

            {{-- Contact --}}
            <div class="flex flex-wrap items-center justify-center gap-6 text-sm text-muted-foreground">
                @if(config('app.phone'))
                    <a href="tel:{{ config('app.phone') }}" class="inline-flex cursor-pointer items-center gap-1.5 transition-colors hover:text-footer-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ config('app.phone') }}</span>
                    </a>
                @endif
                @if(config('app.phone2'))
                    <a href="tel:{{ config('app.phone2') }}" class="inline-flex cursor-pointer items-center gap-1.5 transition-colors hover:text-footer-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ config('app.phone2') }}</span>
                    </a>
                @endif
                <span class="inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <x-ui.email-image-link color="ffffff" :font-size="14" class="transition-colors hover:text-footer-foreground" />
                </span>
            </div>

            {{-- Social --}}
            <div class="flex items-center gap-3">
                @foreach($socialLinks as $social)
                    <a href="{{ data_get($social, 'url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="{{ data_get($social, 'name') }}" class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary hover:bg-primary/5 hover:text-primary">
                        <i class="fa-brands {{ data_get($social, 'icon') }} text-[14px]" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>

            {{-- Copyright --}}
            <div class="border-t border-border pt-6 text-xs text-muted-foreground">
                {{ $footerData['copyright'] ?? '' }} · {{ $footerData['developed_by'] ?? '' }}
                <a href="{{ $footerData['developed_by_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="cursor-pointer hover:underline hover:text-footer-foreground">{{ $footerData['developed_by_name'] ?? '' }}</a>
            </div>
        </div>
    </div>
</footer>
