{{-- Mobile Menu v1: Dropdown (full-width panel slides down from header) --}}
<div
    x-show="mobileMenuOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-1"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-1"
    x-cloak
    class="border-t border-border bg-header px-4 pb-4 md:hidden"
>
    <nav class="flex flex-col space-y-1 pt-3">
        @foreach($navLinks as $link)
            <a
                href="{{ data_get($link, 'url', '#') }}"
                @class([
                    'cursor-pointer rounded-div px-3 py-2 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground',
                    'bg-accent text-accent-foreground' => request()->url() === data_get($link, 'url'),
                    'text-header-foreground' => request()->url() !== data_get($link, 'url'),
                ])
            >
                {{ data_get($link, 'name', 'Link') }}
            </a>
        @endforeach
    </nav>
    @include('themes.guest_default.app.header.cta-buttons-mobile')
</div>
