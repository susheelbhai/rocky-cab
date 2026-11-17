{{-- Mobile Menu v2: Side drawer (slides in from the left with backdrop overlay) --}}

{{-- Backdrop --}}
<div
    x-show="mobileMenuOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="mobileMenuOpen = false"
    x-cloak
    class="fixed inset-0 z-[998] bg-black/50 md:hidden"
></div>

{{-- Drawer --}}
<div
    x-show="mobileMenuOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    x-cloak
    class="fixed inset-y-0 left-0 z-[999] flex w-72 flex-col bg-header shadow-xl md:hidden"
>
    {{-- Drawer Header --}}
    <div class="flex items-center justify-between border-b border-border px-4 py-3.5">
        @include('themes.guest_default.app.header.header-logo', ['href' => route('home')])
        <button
            @click="mobileMenuOpen = false"
            class="flex cursor-pointer items-center justify-center rounded-div p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
            aria-label="Close menu"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Nav Links --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4">
        <div class="flex flex-col space-y-1">
            @foreach($navLinks as $link)
                <a
                    href="{{ data_get($link, 'url', '#') }}"
                    @class([
                        'cursor-pointer rounded-div px-3 py-2.5 text-sm font-medium transition-colors hover:bg-muted hover:text-primary',
                        'bg-muted text-primary' => request()->url() === data_get($link, 'url'),
                        'text-header-foreground' => request()->url() !== data_get($link, 'url'),
                    ])
                >
                    {{ data_get($link, 'name', 'Link') }}
                </a>
            @endforeach
        </div>
    </nav>

    {{-- CTA / Auth at bottom --}}
    <div class="border-t border-border px-3 py-4">
        @include('themes.guest_default.app.header.cta-buttons-mobile')
    </div>
</div>
