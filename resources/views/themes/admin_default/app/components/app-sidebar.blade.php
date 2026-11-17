{{--
    App Sidebar Navigation Component
    Renders the full sidebar navigation with menu items, groups, active states, and collapsible children.

    Props:
        $menuItems - array of menu items, each with:
            - title (string)
            - icon (string, optional) - icon class (e.g. "fas fa-home")
            - route (string, optional) - named route
            - href (string, optional) - direct URL
            - active (bool, optional)
            - children (array, optional) - nested menu items
            - group (string, optional) - group label
            - items (array, optional) - items within a group
--}}
@php
    $menuItems = $menuItems ?? [];
@endphp

<nav class="flex flex-col gap-1 flex-1 overflow-y-auto px-2 py-3">
    @foreach ($menuItems as $item)
        @if (!empty($item['group']))
            {{-- Group Label --}}
            <div class="px-3 py-2 mt-4 first:mt-0">
                <span class="text-xs font-semibold uppercase tracking-wider text-sidebar-foreground/50">
                    {{ $item['group'] }}
                </span>
            </div>

            @if (!empty($item['items']))
                @foreach ($item['items'] as $groupItem)
                    @relativeInclude('partials.sidebar-menu-item', ['item' => $groupItem])
                @endforeach
            @endif
        @else
            @relativeInclude('partials.sidebar-menu-item', ['item' => $item])
        @endif
    @endforeach
</nav>
