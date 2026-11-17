{{-- Shared CTA + Auth buttons for all header variants --}}
{{-- CTA: controlled by ShareDataMiddleware (config('app.header_cta_buttons')) --}}
{{-- Auth: controlled by login route availability (Route::has('login')) --}}
{{-- Both are independent — none, either, or both can show --}}
@php
    $ctaButtons = collect(config('app.header_cta_buttons', []))->filter(fn ($b) => $b['visible'] && $b['url'])->values()->toArray();
    $showHeaderAuth = \Route::has('login');
@endphp

<div class="hidden items-center gap-2 {{ $breakpoint ?? 'md' }}:flex">
    @foreach($ctaButtons as $btn)
        <a
            href="{{ $btn['url'] }}"
            @class([
                'inline-flex cursor-pointer items-center gap-2 rounded-button px-4 py-2 text-sm font-medium transition-colors',
                'border border-primary bg-white text-primary hover:bg-primary hover:text-primary-foreground' => $btn['style'] === 'outline',
                'bg-primary text-primary-foreground hover:bg-primary/90' => $btn['style'] === 'solid',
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
