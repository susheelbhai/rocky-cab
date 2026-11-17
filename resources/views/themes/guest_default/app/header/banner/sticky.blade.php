{{-- Banner header — sticky: CTA buttons style --}}
{{-- Transparent initially, blur background when stuck after scroll --}}


@php
    if (empty($navLinks)) {
        $navData = include resource_path('data/php/user.php');
        $navLinks = $navData['guestMenuItems'] ?? $navData['mainNavItems'] ?? [];
    }
    $navLinks = collect($navLinks)
        ->filter(fn ($link) => \Route::has($link['routeName'] ?? ''))
        ->map(function ($link) {
            $link['url'] = route($link['routeName']);
            return $link;
        })->toArray();
    $showHeaderAuth = \Route::has('login');
@endphp

<header
    class="sticky top-0 z-50 border-b text-header-foreground transition-colors duration-200"
    x-data="{ mobileMenuOpen: false, isStuck: false }"
    x-init="window.addEventListener('scroll', () => { isStuck = $el.getBoundingClientRect().top <= 0 && window.scrollY > 0 }, { passive: true })"
    :class="isStuck ? 'border-border/50 bg-white/80 shadow-sm backdrop-blur dark:bg-slate-900/80' : 'border-transparent bg-transparent'"
>
    <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3">
        {{-- Logo --}}
        @include('themes.guest_default.app.header.header-logo', ['href' => route('home')])

        {{-- Desktop navigation — center --}}
        <nav class="hidden items-center gap-1 lg:flex">
            @foreach($navLinks as $link)
                <a
                    href="{{ data_get($link, 'url', '#') }}"
                    @class([
                        'cursor-pointer px-3 py-2 text-sm font-medium transition-colors hover:text-primary',
                        'text-primary' => request()->url() === data_get($link, 'url', '#'),
                        'text-header-foreground' => request()->url() !== data_get($link, 'url', '#'),
                    ])
                >
                    {{ data_get($link, 'name', 'Link') }}
                </a>
            @endforeach
        </nav>

        {{-- Right section: CTA or Auth --}}
        @include('themes.guest_default.app.header.cta-buttons', ['breakpoint' => 'lg'])

        {{-- Mobile hamburger button --}}
        <button
            @click="mobileMenuOpen = !mobileMenuOpen"
            class="flex cursor-pointer items-center justify-center text-header-foreground lg:hidden"
            aria-label="Toggle mobile menu"
        >
            <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="mobileMenuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    @include('themes.guest_default.app.header.mobile-menu.index')
</header>
