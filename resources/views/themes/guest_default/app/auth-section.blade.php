{{-- Authentication buttons or user menu in guest header --}}
{{-- Shows Login/Register for guests, avatar+dropdown for authenticated users --}}
@props(['user' => null])

@php
    $user = $user ?? auth()->user();
@endphp

@if($user)
    {{-- Authenticated: user avatar + dropdown --}}
    <div x-data="{ open: false }" class="relative">
        <button
            @click="open = !open"
            class="flex cursor-pointer h-10 w-10 items-center justify-center overflow-hidden rounded-full border border-border bg-muted transition hover:border-primary"
        >
            <img
                src="{{ $user->profile_pic ?: '/images/avatar.svg' }}"
                alt="Profile"
                class="h-full w-full object-cover"
            />
        </button>

        {{-- Dropdown menu --}}
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.away="open = false"
            x-cloak
            class="absolute right-0 z-50 mt-2 w-48 rounded-div border border-border bg-card py-1 shadow-lg"
        >
            @if (\Route::has('profile.show'))
                <a href="{{ route('profile.show') }}" class="block cursor-pointer px-4 py-2 text-sm text-card-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                    Profile
                </a>
            @endif
            @if (\Route::has('dashboard'))
                <a href="{{ route('dashboard') }}" class="block cursor-pointer px-4 py-2 text-sm text-card-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                    Dashboard
                </a>
            @endif
            @if (\Route::has('logout'))
                <div class="my-1 border-t border-border"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full cursor-pointer px-4 py-2 text-left text-sm text-card-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                        Logout
                    </button>
                </form>
            @endif
        </div>
    </div>
@else
    {{-- Guest: Login and Register buttons --}}
    @if (\Route::has('login') || \Route::has('register'))
        <div class="flex items-center gap-2">
            @if (\Route::has('login'))
                <a
                    href="{{ route('login') }}"
                    class="cursor-pointer rounded-button border border-border bg-card px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                >
                    Login
                </a>
            @endif
            @if (\Route::has('register'))
                <a
                    href="{{ route('register') }}"
                    class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                >
                    Register
                </a>
            @endif
        </div>
    @endif
@endif
