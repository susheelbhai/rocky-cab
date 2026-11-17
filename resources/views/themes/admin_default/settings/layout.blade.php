@props([
    'heading' => '',
    'subheading' => '',
    'navItems' => [],
])

<div class="px-4 py-6">
    {{-- Page heading --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-foreground">Settings</h1>
        <p class="text-sm text-muted-foreground mt-1">Manage your profile and account settings</p>
    </div>

    {{-- Two-column layout: sidebar nav + content --}}
    <div class="grid grid-cols-1 md:grid-cols-[16rem_1fr] gap-0">
        {{-- Left sidebar navigation --}}
        <aside class="w-full md:w-64 md:border-r md:border-border md:pr-6 pb-4 md:pb-0">
            <nav class="flex flex-col space-y-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] ?? '#' }}"
                        class="cursor-pointer inline-flex h-9 items-center px-3 text-sm transition-colors
                            {{ !empty($item['active'])
                                ? 'bg-accent text-accent-foreground font-medium rounded-div'
                                : 'text-muted-foreground hover:text-foreground' }}"
                    >
                        {{ $item['label'] ?? '' }}
                    </a>
                @endforeach
            </nav>
        </aside>

        {{-- Mobile separator --}}
        <div class="block md:hidden border-t border-border my-4"></div>

        {{-- Right content area --}}
        <div class="flex-1 p-6">
            @if ($heading)
                <h2 class="text-2xl font-bold text-foreground">{{ $heading }}</h2>
            @endif

            @if ($subheading)
                <p class="text-sm text-muted-foreground mt-1">{{ $subheading }}</p>
            @endif

            <div class="mt-5 w-full max-w-lg">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
