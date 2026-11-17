{{--
    Admin App Sidebar Layout
    Mirrors: resources/js/themes/admin_default/app/app-sidebar-layout.tsx
             + components/app-sidebar.tsx
             + components/app-sidebar-header.tsx
             + components/app-logo.tsx

    Props:
        $menuItems - array of sidebar navigation items
        $footerNavItems - array of footer nav items (e.g. Settings)
        $profileNavItems - array of profile dropdown items
        $authUser - authenticated user object (name, email, avatar)
        $notificationData - array with unreadNotificationsCount, unreadNotifications, all_notifications_url
        $breadcrumbs - array of breadcrumb items
        $setting - settings object with logo paths
        $appearance - light|dark|system
        $dashboardUrl - URL for logo link
--}}
@php
    $title = $title ?? config('app.name');
    $breadcrumbs = $breadcrumbs ?? [];
    $menuItems = $menuItems ?? [];
    $footerNavItems = $footerNavItems ?? [];
    $profileNavItems = $profileNavItems ?? [];
    $authUser = $authUser ?? null;
    $notificationData = $notificationData ?? [];
    $appearance = $appearance ?? config('app.appearance_default', 'light');

    $setting = $setting ?? null;
    $appName = config('app.name', 'App');
    $dashboardUrl = $dashboardUrl ?? url('/dashboard');

    // Logo URLs for dynamic switching (collapse + theme)
    $darkLogo = config('app.dark_logo', '');
    $lightLogo = config('app.light_logo', '');
    $squareDarkLogo = config('app.square_dark_logo', '');
    $squareLightLogo = config('app.square_light_logo', '');

    $unreadCount = $notificationData['unreadNotificationsCount'] ?? 0;
    $unreadNotifications = $notificationData['unreadNotifications'] ?? [];
    $allNotificationsUrl = $notificationData['all_notifications_url'] ?? '#';
    $showNotifications = $showNotifications ?? true;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-appearance="{{ $appearance }}" @class(['dark' => $appearance == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ $appName }}</title>

    <link rel="icon" href="{{ config('app.favicon', '/favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    <script>
        (function () {
            var stored = null;
            try { stored = localStorage.getItem('appearance'); } catch (e) {}
            var appearance = stored || document.documentElement.dataset.appearance || 'light';
            document.documentElement.setAttribute('data-appearance', appearance);
            if (appearance === 'dark') {
                document.documentElement.classList.add('dark');
            } else if (appearance === 'system' && window.matchMedia) {
                if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    <style>
        html { background-color: oklch(1 0 0); }
        html.dark { background-color: oklch(0.145 0 0); }
    </style>

    @vite(['resources/css/app.css'])
    {{ $head ?? '' }}
</head>
<body class="min-h-screen bg-background text-foreground overflow-x-hidden">
    <div
        x-data="{
            sidebarOpen: true,
            isDark: document.documentElement.classList.contains('dark'),
            profileOpen: false,
            notifOpen: false,
            logos: {
                dark: '{{ $darkLogo }}',
                light: '{{ $lightLogo }}',
                squareDark: '{{ $squareDarkLogo }}',
                squareLight: '{{ $squareLightLogo }}'
            },
            get logoSrc() {
                if (this.sidebarOpen) {
                    return this.isDark ? this.logos.light : this.logos.dark;
                }
                return this.isDark ? this.logos.squareLight : this.logos.squareDark;
            }
        }"
        x-init="
            const observer = new MutationObserver(() => { isDark = document.documentElement.classList.contains('dark'); });
            observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        "
        @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
        class="min-h-screen flex"
    >
        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-30 flex flex-col border-r border-border bg-sidebar text-sidebar-foreground transition-all duration-200 ease-in-out"
            :class="sidebarOpen ? 'w-64' : 'w-16'"
        >
            {{-- Sidebar Header — Logo (mirrors AppLogo.tsx) --}}
            <div class="flex items-center border-b border-border px-4 py-3" :class="!sidebarOpen && 'px-2 justify-center'">
                <a
                    href="{{ $dashboardUrl }}"
                    class="flex items-center gap-2 cursor-pointer overflow-hidden"
                    :class="!sidebarOpen && 'justify-center'"
                >
                    <template x-if="logoSrc">
                        <img
                            :src="logoSrc"
                            alt="{{ $appName }}"
                            class="object-contain transition-all duration-200"
                            :class="sidebarOpen ? 'h-10 w-auto' : 'h-8 w-8'"
                        />
                    </template>
                    <template x-if="!logoSrc">
                        <span class="flex items-center justify-center h-8 w-8 rounded-div bg-primary text-primary-foreground font-bold text-sm">
                            {{ mb_strtoupper(mb_substr($appName, 0, 1)) }}
                        </span>
                    </template>
                </a>
            </div>

            {{-- Sidebar Navigation (mirrors NavMain.tsx) --}}
            <div class="flex-1 overflow-y-auto" x-show="sidebarOpen" x-cloak>
                @relativeInclude('components.app-sidebar', ['menuItems' => $menuItems])
            </div>

            {{-- Collapsed sidebar: show only icons --}}
            <div class="flex-1 overflow-y-auto px-1 py-3" x-show="!sidebarOpen" x-cloak>
                @foreach ($menuItems as $item)
                    @if (!empty($item['group']) && !empty($item['items']))
                        @foreach ($item['items'] as $groupItem)
                            @php
                                $itemUrl = '#';
                                if (!empty($groupItem['route']) && \Illuminate\Support\Facades\Route::has($groupItem['route'])) {
                                    $itemUrl = route($groupItem['route']);
                                } elseif (!empty($groupItem['href'])) {
                                    $itemUrl = $groupItem['href'];
                                }
                            @endphp
                            <a
                                href="{{ $itemUrl }}"
                                class="flex cursor-pointer items-center justify-center h-10 w-full rounded-div mb-1 transition-colors text-sidebar-foreground/80 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                                title="{{ $groupItem['title'] ?? '' }}"
                            >
                                @if (!empty($groupItem['icon']))
                                    <i class="{{ $groupItem['icon'] }} text-sm"></i>
                                @else
                                    <span class="text-xs font-medium">{{ mb_strtoupper(mb_substr($groupItem['title'] ?? '', 0, 1)) }}</span>
                                @endif
                            </a>
                        @endforeach
                    @elseif (empty($item['group']))
                        @php
                            $itemUrl = '#';
                            if (!empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route'])) {
                                $itemUrl = route($item['route']);
                            } elseif (!empty($item['href'])) {
                                $itemUrl = $item['href'];
                            }
                        @endphp
                        <a
                            href="{{ $itemUrl }}"
                            class="flex cursor-pointer items-center justify-center h-10 w-full rounded-div mb-1 transition-colors text-sidebar-foreground/80 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                            title="{{ $item['title'] ?? '' }}"
                        >
                            @if (!empty($item['icon']))
                                <i class="{{ $item['icon'] }} text-sm"></i>
                            @else
                                <span class="text-xs font-medium">{{ mb_strtoupper(mb_substr($item['title'] ?? '', 0, 1)) }}</span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>

            {{-- Sidebar Footer (mirrors NavFooter + NavUser) --}}
            <div class="border-t border-border">
                {{-- Footer Nav Items (e.g. Settings) --}}
                @if (!empty($footerNavItems))
                    <div class="px-2 py-2" x-show="sidebarOpen" x-cloak>
                        @foreach ($footerNavItems as $footerItem)
                            @php
                                $footerUrl = '#';
                                if (!empty($footerItem['routeName']) && \Illuminate\Support\Facades\Route::has($footerItem['routeName'])) {
                                    $footerUrl = route($footerItem['routeName']);
                                } elseif (!empty($footerItem['href'])) {
                                    $footerUrl = $footerItem['href'];
                                }
                            @endphp
                            <a href="{{ $footerUrl }}" class="flex cursor-pointer items-center gap-2 px-3 py-2 text-sm rounded-div text-sidebar-foreground/80 hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-colors">
                                @if (!empty($footerItem['icon']))
                                    <i class="fas fa-{{ $footerItem['icon'] }} h-4 w-4"></i>
                                @endif
                                <span>{{ $footerItem['title'] ?? '' }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- User Profile (mirrors NavUser.tsx) --}}
                @if ($authUser)
                    <div class="relative px-2 py-2" x-data="{ profileOpen: false }">
                        <button
                            @click="profileOpen = !profileOpen"
                            class="flex w-full cursor-pointer items-center gap-2 px-3 py-2 text-sm rounded-div hover:bg-accent transition-colors"
                            :class="!sidebarOpen && 'justify-center px-0'"
                        >
                            {{-- Avatar --}}
                            @if(($authUser['user']->profile_pic ?? null) && $authUser['user']->profile_pic !== '/images/avatar.svg')
                                <img src="{{ $authUser['user']->profile_pic }}" alt="{{ $authUser['user']['name'] ?? '' }}" class="h-8 w-8 shrink-0 rounded-full object-cover" />
                            @else
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-muted-foreground">
                                    {{ mb_strtoupper(mb_substr($authUser['user']['name'] ?? $authUser['name'] ?? 'U', 0, 2)) }}
                                </span>
                            @endif
                            {{-- Name + email --}}
                            <span x-show="sidebarOpen" x-cloak class="flex-1 text-left truncate">
                                <span class="block truncate font-medium text-sidebar-foreground">{{ $authUser['user']['name'] ?? $authUser['name'] ?? '' }}</span>
                            </span>
                            {{-- Chevron --}}
                            <svg x-show="sidebarOpen" x-cloak class="h-4 w-4 shrink-0 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4M8 15l4 4 4-4" />
                            </svg>
                        </button>

                        {{-- Profile Dropdown (mirrors UserMenuContent.tsx) --}}
                        <div
                            x-show="profileOpen"
                            x-cloak
                            @click.outside="profileOpen = false"
                            class="absolute bottom-full left-2 right-2 mb-2 rounded-div border border-border bg-card shadow-lg z-50"
                        >
                            {{-- User info header --}}
                            <div class="flex items-center gap-2 px-3 py-2 border-b border-border">
                                @if(($authUser['user']->profile_pic ?? null) && $authUser['user']->profile_pic !== '/images/avatar.svg')
                                    <img src="{{ $authUser['user']->profile_pic }}" alt="{{ $authUser['user']['name'] ?? '' }}" class="h-8 w-8 shrink-0 rounded-full object-cover" />
                                @else
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-muted text-xs font-medium text-muted-foreground">
                                        {{ mb_strtoupper(mb_substr($authUser['user']['name'] ?? $authUser['name'] ?? 'U', 0, 2)) }}
                                    </span>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="truncate text-sm font-medium text-card-foreground">{{ $authUser['user']['name'] ?? $authUser['name'] ?? '' }}</div>
                                    <div class="truncate text-xs text-muted-foreground">{{ $authUser['user']['email'] ?? $authUser['email'] ?? '' }}</div>
                                </div>
                            </div>
                            {{-- Menu items --}}
                            @foreach ($profileNavItems as $profileItem)
                                @php
                                    $profileUrl = '#';
                                    if (!empty($profileItem['routeName']) && \Illuminate\Support\Facades\Route::has($profileItem['routeName'])) {
                                        $profileUrl = route($profileItem['routeName']);
                                    }
                                    $isLogout = str_contains(strtolower($profileItem['title'] ?? ''), 'log out');
                                @endphp
                                @if ($isLogout)
                                    <form method="POST" action="{{ $profileUrl }}">
                                        @csrf
                                        <button type="submit" class="flex w-full cursor-pointer items-center gap-2 px-3 py-2 text-sm text-card-foreground hover:bg-accent transition-colors">
                                            <i class="fas fa-sign-out-alt h-4 w-4 text-muted-foreground"></i>
                                            <span>{{ $profileItem['title'] }}</span>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ $profileUrl }}" class="flex cursor-pointer items-center gap-2 px-3 py-2 text-sm text-card-foreground hover:bg-accent transition-colors">
                                        @if (!empty($profileItem['icon']))
                                            <i class="fas fa-{{ $profileItem['icon'] }} h-4 w-4 text-muted-foreground"></i>
                                        @endif
                                        <span>{{ $profileItem['title'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </aside>

        {{-- Main Content --}}
        <div
            class="flex-1 min-h-screen transition-all duration-200 ease-in-out"
            :class="sidebarOpen ? 'ml-64' : 'ml-16'"
        >
            {{-- Top Header Bar (mirrors AppSidebarHeader.tsx) --}}
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-2 border-b border-border bg-background px-4 md:px-6">
                <div class="flex w-full items-center justify-between">
                    <div class="flex items-center gap-2">
                        {{-- Sidebar trigger --}}
                        <button
                            type="button"
                            class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-div text-muted-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                            aria-label="Toggle sidebar"
                            @click="$dispatch('toggle-sidebar')"
                        >
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
                            </svg>
                        </button>

                        {{-- Breadcrumbs --}}
                        @if (!empty($breadcrumbs))
                            <nav aria-label="breadcrumb" class="text-sm text-muted-foreground hidden md:flex items-center">
                                @foreach ($breadcrumbs as $i => $crumb)
                                    @if ($i > 0)
                                        <span class="mx-1.5 text-border">/</span>
                                    @endif
                                    @if (!empty($crumb['href']) && $crumb['href'] !== '#' && !$loop->last)
                                        <a href="{{ $crumb['href'] }}" class="cursor-pointer hover:text-foreground">{{ $crumb['title'] }}</a>
                                    @else
                                        <span class="text-foreground">{{ $crumb['title'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        {{-- Notification Bell (mirrors NotificationComponent.tsx) --}}
                        @if ($showNotifications)
                        <div class="relative" x-data="{ notifOpen: false }">
                            <button
                                @click="notifOpen = !notifOpen"
                                class="relative flex items-center justify-center h-8 w-8 cursor-pointer hover:bg-accent rounded-full focus:outline-none"
                                aria-label="Notifications"
                            >
                                <svg class="w-5 h-5 text-muted-foreground" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a3.001 3.001 0 01-5.714 0M6.5 8.25a5.25 5.25 0 1111 0c0 1.172.26 2.318.764 3.338.37.76.736 1.53.736 2.162 0 1.386-1.014 2.25-2.25 2.25H7.25c-1.236 0-2.25-.864-2.25-2.25 0-.632.366-1.402.736-2.162A8.96 8.96 0 006.5 8.25z" />
                                </svg>
                                @if ($unreadCount > 0)
                                    <span class="absolute -top-1 -right-1 bg-destructive text-white rounded-full px-1.5 text-xs font-bold min-w-[1.25rem] text-center">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            {{-- Notification Dropdown (mirrors NotificationBox.tsx) --}}
                            <div
                                x-show="notifOpen"
                                x-cloak
                                @click.outside="notifOpen = false"
                                class="absolute right-0 mt-2 w-80 bg-card border border-border rounded-div shadow-lg z-50"
                            >
                                <div class="p-4 border-b border-border font-semibold text-card-foreground">Unread Notifications</div>
                                <ul class="max-h-72 overflow-y-auto divide-y divide-border">
                                    @forelse (array_slice($unreadNotifications, 0, 5) as $notification)
                                        <li class="p-4 hover:bg-muted cursor-pointer text-sm">
                                            <a href="{{ $notification['href'] ?? '#' }}" class="block">
                                                <div class="font-medium text-card-foreground">{{ $notification['data']['title'] ?? 'Notification' }}</div>
                                                <div class="text-muted-foreground">{{ $notification['data']['data']['message'] ?? '' }}</div>
                                                <div class="text-xs text-muted-foreground mt-1">{{ $notification['created_date_time'] ?? '' }}</div>
                                            </a>
                                        </li>
                                    @empty
                                        <li class="p-4 text-muted-foreground text-sm text-center">No unread notifications</li>
                                    @endforelse
                                </ul>
                                <div class="p-2 border-t border-border flex justify-center">
                                    <a href="{{ $allNotificationsUrl }}" class="text-primary hover:underline text-sm font-medium cursor-pointer">
                                        See all notifications
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Appearance Toggle --}}
                        @include('components.starter-kit-appearance-toggle')
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 overflow-auto">
                <div class="mx-auto w-full max-w-7xl px-4 py-6 md:px-6">
                    {{-- Flash messages --}}
                    @include('components.ui.flash-message-handler')

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
