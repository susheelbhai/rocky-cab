{{-- Shared mobile CTA + Auth buttons for all header variants --}}
@php
    $ctaButtons = collect(config('app.header_cta_buttons', []))->filter(fn ($b) => $b['visible'] && $b['url'])->values()->toArray();
    $showHeaderAuth = \Route::has('login');
@endphp

@if(count($ctaButtons) > 0 || $showHeaderAuth)
    <div class="mt-3 flex flex-col gap-2 border-t border-border pt-3">
        @foreach($ctaButtons as $btn)
            <a
                href="{{ $btn['url'] }}"
                @class([
                    'inline-flex cursor-pointer items-center justify-center gap-2 rounded-button px-4 py-2 text-sm font-medium',
                    'border border-primary text-primary' => $btn['style'] === 'outline',
                    'bg-primary text-primary-foreground' => $btn['style'] === 'solid',
                ])
            >
                {!! $btn['svg'] !!}
                {{ $btn['label'] }}
            </a>
        @endforeach

        @if($showHeaderAuth)
            @include('themes.guest_default.app.header.notification-bell')
            @include('themes.guest_default.app.auth-section')
        @endif
    </div>
@endif
