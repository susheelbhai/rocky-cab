{{-- Version 1 — Multi-column (brand + social left, link groups, copyright bottom) --}}
@php
    $links = $footerData['links'] ?? [];
    $socialLinks = $footerData['socialLinks'] ?? [];
    $copyright = $footerData['copyright'] ?? '© ' . date('Y') . ' ' . config('app.name') . '. All rights reserved.';
    $developedBy = $footerData['developed_by'] ?? 'Developed by';
    $developedByName = $footerData['developed_by_name'] ?? '';
    $developedByUrl = $footerData['developed_by_url'] ?? '#';
@endphp

<footer class="border-t border-border bg-footer text-footer-foreground">
    <div class="mx-auto w-full max-w-7xl px-4 py-10">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-{{ count($links) + 1 }}">
            {{-- Brand column --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="cursor-pointer inline-block">
                    @if(config('app.light_logo'))
                        <img src="{{ asset(config('app.light_logo')) }}" alt="{{ config('app.name') }}" class="h-10 w-auto" />
                    @else
                        <span class="text-xl font-bold text-footer-foreground">{{ config('app.name') }}</span>
                    @endif
                </a>

                @if(config('app.tagline'))
                    <p class="max-w-xs text-sm text-muted-foreground">{{ config('app.tagline') }}</p>
                @endif

                @if(count($socialLinks) > 0)
                    <div class="flex items-center gap-3 pt-2">
                        @foreach($socialLinks as $social)
                            <a href="{{ data_get($social, 'url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="{{ data_get($social, 'name', 'Social') }}" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-muted text-muted-foreground transition-all hover:-translate-y-0.5 hover:bg-primary hover:text-primary-foreground">
                                <i class="fa-brands {{ data_get($social, 'icon', 'fa-link') }} text-[14px] leading-none" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Link group columns --}}
            @foreach($links as $group)
                <div>
                    <h3 class="mb-3 text-sm font-semibold tracking-wide text-footer-foreground">{{ data_get($group, 'title', 'Links') }}</h3>
                    <ul class="space-y-2">
                        @foreach(data_get($group, 'items', []) as $item)
                            <li>
                                <a href="{{ data_get($item, 'url', '#') }}" class="cursor-pointer text-sm text-muted-foreground transition-colors hover:text-footer-foreground">
                                    {{ data_get($item, 'name', 'Link') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-8 border-t border-border pt-6 text-center text-xs text-muted-foreground">
            {{ $copyright }} · {{ $developedBy }}
            <a href="{{ $developedByUrl }}" target="_blank" rel="noopener noreferrer" class="cursor-pointer hover:underline hover:text-footer-foreground">{{ $developedByName }}</a>
        </div>
    </div>
</footer>
