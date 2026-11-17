{{--
    Sidebar Menu Item Partial
    Renders a single menu item (with optional collapsible children).

    Props:
        $item - array with title, icon, route, href, active, children
--}}
@php
    // Determine if this item is active
    $isActive = !empty($item['active']);
    if (!$isActive && !empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
        $isActive = request()->routeIs($item['route'] . '*');
    }
    if (!$isActive && !empty($item['href'])) {
        $isActive = request()->is(ltrim($item['href'], '/') . '*');
    }

    // Check if any child is active
    $hasChildren = !empty($item['children']);
    if (!$isActive && $hasChildren) {
        foreach ($item['children'] as $child) {
            if (!empty($child['active'])) { $isActive = true; break; }
            if (!empty($child['route']) && \Illuminate\Support\Facades\Route::has($child['route']) && request()->routeIs($child['route'] . '*')) { $isActive = true; break; }
            if (!empty($child['href']) && request()->is(ltrim($child['href'], '/') . '*')) { $isActive = true; break; }
        }
    }

    // Determine URL
    $url = '#';
    if (!empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
        $url = route($item['route']);
    } elseif (!empty($item['href'])) {
        $url = $item['href'];
    }
@endphp

@if ($hasChildren)
    {{-- Parent item with collapsible children --}}
    <div x-data="{ open: {{ $isActive ? 'true' : 'false' }} }" class="w-full">
        <button
            type="button"
            @click="open = !open"
            class="flex w-full cursor-pointer items-center gap-2 px-3 py-2 text-sm rounded-div transition-colors
                {{ $isActive ? 'bg-sidebar-accent text-sidebar-accent-foreground font-medium' : 'text-sidebar-foreground/80 hover:text-sidebar-accent-foreground hover:bg-sidebar-accent' }}"
            :aria-expanded="open.toString()"
        >
            {{-- Icon --}}
            @if (!empty($item['icon']))
                <span class="flex h-4 w-4 items-center justify-center shrink-0">
                    <i class="{{ $item['icon'] }}"></i>
                </span>
            @endif

            <span class="flex-1 text-left truncate">{{ $item['title'] ?? '' }}</span>

            {{-- Chevron --}}
            <svg
                class="h-4 w-4 shrink-0 transition-transform duration-200"
                :class="open ? 'rotate-90' : ''"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        {{-- Children --}}
        <div x-show="open" x-collapse x-cloak class="ml-4 mt-1 space-y-1">
            @foreach ($item['children'] as $child)
                @php
                    $childActive = !empty($child['active']);
                    if (!$childActive && !empty($child['route']) && \Illuminate\Support\Facades\Route::has($child['route'])) {
                        $childActive = request()->routeIs($child['route'] . '*');
                    }
                    if (!$childActive && !empty($child['href'])) {
                        $childActive = request()->is(ltrim($child['href'], '/') . '*');
                    }

                    $childUrl = '#';
                    if (!empty($child['route']) && \Illuminate\Support\Facades\Route::has($child['route'])) {
                        $childUrl = route($child['route']);
                    } elseif (!empty($child['href'])) {
                        $childUrl = $child['href'];
                    }
                @endphp
                <a
                    href="{{ $childUrl }}"
                    class="flex cursor-pointer items-center gap-2 px-3 py-2 text-sm rounded-div transition-colors
                        {{ $childActive ? 'bg-sidebar-accent text-sidebar-accent-foreground font-medium' : 'text-sidebar-foreground/80 hover:text-sidebar-accent-foreground hover:bg-sidebar-accent' }}"
                >
                    @if (!empty($child['icon']))
                        <span class="flex h-4 w-4 items-center justify-center shrink-0">
                            <i class="{{ $child['icon'] }}"></i>
                        </span>
                    @endif
                    <span class="truncate">{{ $child['title'] ?? '' }}</span>
                </a>
            @endforeach
        </div>
    </div>
@else
    {{-- Single menu item --}}
    <a
        href="{{ $url }}"
        class="flex cursor-pointer items-center gap-2 px-3 py-2 text-sm rounded-div transition-colors
            {{ $isActive ? 'bg-sidebar-accent text-sidebar-accent-foreground font-medium' : 'text-sidebar-foreground/80 hover:text-sidebar-accent-foreground hover:bg-sidebar-accent' }}"
    >
        @if (!empty($item['icon']))
            <span class="flex h-4 w-4 items-center justify-center shrink-0">
                <i class="{{ $item['icon'] }}"></i>
            </span>
        @endif
        <span class="truncate">{{ $item['title'] ?? '' }}</span>
    </a>
@endif
