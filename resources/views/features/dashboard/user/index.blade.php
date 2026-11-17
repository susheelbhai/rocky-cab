<x-layout.user.app-sidebar>
    <x-slot name="head">
        <title>Dashboard | {{ config('app.name') }}</title>
    </x-slot>

    <div class="mx-auto w-full max-w-4xl px-4 py-8">
        {{-- Welcome Section --}}
        <div class="mb-8 rounded-div border border-border bg-card p-6">
            <div class="flex items-center gap-4">
                @if($user['profile_pic'])
                    <img src="{{ $user['profile_pic'] }}" alt="" class="h-16 w-16 rounded-full object-cover" />
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                        <svg class="h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-semibold text-foreground">
                        Welcome back, {{ $user['name'] }}
                    </h1>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ $user['email'] }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Account Details --}}
        <div class="mb-8 rounded-div border border-border bg-card p-6">
            <h2 class="mb-4 text-lg font-medium text-foreground">Account Details</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase text-muted-foreground">Name</p>
                    <p class="mt-1 text-sm text-foreground">{{ $user['name'] }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-muted-foreground">Email</p>
                    <p class="mt-1 text-sm text-foreground">{{ $user['email'] }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-muted-foreground">Phone</p>
                    <p class="mt-1 text-sm text-foreground">{{ $user['phone'] ?: 'Not added' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-muted-foreground">Member Since</p>
                    <p class="mt-1 text-sm text-foreground">{{ $user['created_date'] }}</p>
                </div>
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach($quickLinks as $link)
                <a href="{{ route($link['route']) }}" class="cursor-pointer rounded-div border border-border bg-card p-5 transition-colors hover:bg-accent">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                            <svg class="h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                @if($link['icon'] === 'user')
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                @elseif($link['icon'] === 'settings')
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                @endif
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-foreground">{{ $link['title'] }}</h3>
                            <p class="mt-1 text-sm text-muted-foreground">{{ $link['description'] }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-layout.user.app-sidebar>
