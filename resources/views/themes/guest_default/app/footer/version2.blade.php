{{-- Version 2 — 4-column (logo, quick links, contact with icons, social) --}}
@php
    $socialLinks = $footerData['socialLinks'] ?? [];
    $quickLinks = collect($footerData['links'] ?? [])->flatMap(fn ($g) => $g['items'])->all();
@endphp

<footer class="bg-footer text-footer-foreground">
    {{-- Gradient accent border --}}
    <div class="h-1 w-full bg-gradient-to-r from-primary via-secondary to-primary"></div>

    <div class="mx-auto w-full max-w-7xl px-4 py-12">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Col 1: Logo + Tagline --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="cursor-pointer inline-block">
                    @if(config('app.light_logo'))
                        <img src="{{ asset(config('app.light_logo')) }}" alt="{{ config('app.name') }}" width="160" height="40" class="h-10 w-auto" />
                    @else
                        <span class="text-xl font-bold text-footer-foreground">{{ config('app.name') }}</span>
                    @endif
                </a>
                @if(config('app.tagline'))
                    <p class="max-w-xs text-sm leading-relaxed text-footer-foreground/70">{{ config('app.tagline') }}</p>
                @endif
            </div>

            {{-- Col 2: Quick Links --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-footer-foreground">Quick Links</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach($quickLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="cursor-pointer text-footer-foreground/70 transition-colors hover:text-primary">{{ $link['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Col 3: Contact Info --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-footer-foreground">Contact Us</h3>
                <ul class="space-y-3 text-sm">
                    @if(config('app.phone'))
                        <li class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:{{ config('app.phone') }}" class="cursor-pointer text-footer-foreground/70 transition-colors hover:text-footer-foreground">{{ config('app.phone') }}</a>
                        </li>
                    @endif
                    @if(config('app.phone2'))
                        <li class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:{{ config('app.phone2') }}" class="cursor-pointer text-footer-foreground/70 transition-colors hover:text-footer-foreground">{{ config('app.phone2') }}</a>
                        </li>
                    @endif
                    @if(config('app.email'))
                        <li class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <x-ui.email-image-link color="ffffff" :font-size="16" :font-weight="400" img-class="inline-block h-4 w-auto max-w-[280px]" class="font-normal text-footer-foreground/70 transition-colors hover:text-footer-foreground" />
                        </li>
                    @endif
                    @php
                        $postalAddress = config('app.postal_address');
                    @endphp
                    @if(is_array($postalAddress) && ! empty($postalAddress['streetAddress']))
                        <li class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <address class="text-footer-foreground/70 not-italic" itemscope itemtype="https://schema.org/PostalAddress">
                                <span class="sr-only">Address</span>
                                <span itemprop="streetAddress">{{ $postalAddress['streetAddress'] }}</span>@if(! empty($postalAddress['addressLocality'])), <span itemprop="addressLocality">{{ $postalAddress['addressLocality'] }}</span>@endif@if(! empty($postalAddress['addressRegion'])), <span itemprop="addressRegion">{{ $postalAddress['addressRegion'] }}</span>@endif@if(! empty($postalAddress['postalCode'])) <span itemprop="postalCode">{{ $postalAddress['postalCode'] }}</span>@endif
                            </address>
                        </li>
                    @elseif(config('app.address'))
                        <li class="flex items-start gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <address class="text-footer-foreground/70 not-italic">{{ config('app.address') }}</address>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Col 4: Social --}}
            <div>
                <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-footer-foreground">Follow Us</h3>
                <div class="flex flex-wrap gap-2.5">
                    @foreach($socialLinks as $social)
                        <a href="{{ data_get($social, 'url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="{{ data_get($social, 'name') }}" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-div border border-border text-footer-foreground/70 transition-all hover:-translate-y-0.5 hover:border-primary hover:text-primary">
                            <i class="fa-brands {{ data_get($social, 'icon') }} text-[13px]" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="mt-10 border-t border-border pt-6 text-center text-xs text-footer-foreground/70">
            {{ $footerData['copyright'] ?? '' }} · {{ $footerData['developed_by'] ?? '' }}
            <a href="{{ $footerData['developed_by_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="cursor-pointer hover:underline hover:text-footer-foreground">{{ $footerData['developed_by_name'] ?? '' }}</a>
        </div>
    </div>
</footer>
