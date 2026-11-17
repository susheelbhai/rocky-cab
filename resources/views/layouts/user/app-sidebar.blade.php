{{--
    User Authenticated App Layout
    Mirrors: resources/js/layouts/user/app-sidebar-layout.tsx
    Theme: user_default sidebar
--}}
@php
    $navData = include resource_path('data/php/user.php');
    $mainNavItems = \App\Support\Subfeatures::filterMenu($navData['mainNavItems'] ?? []);
    $footerNavItems = \App\Support\Subfeatures::filterMenu($navData['footerNavItems'] ?? []);
    $profileNavItems = \App\Support\Subfeatures::filterMenu($navData['profileNavItems'] ?? []);

    $mapItem = function ($item) use (&$mapItem) {
        if (isset($item['name']) && ! isset($item['title'])) {
            $item['title'] = $item['name'];
        }
        if (isset($item['routeName']) && ! isset($item['route'])) {
            $item['route'] = $item['routeName'];
        }
        if (! empty($item['children'])) {
            $item['children'] = array_map($mapItem, $item['children']);
        }
        if (! empty($item['sub_groups'])) {
            foreach ($item['sub_groups'] as &$sub) {
                if (! empty($sub['children'])) {
                    $sub['children'] = array_map($mapItem, $sub['children']);
                }
            }
        }

        return $item;
    };
    $menuItems = array_map($mapItem, $mainNavItems);

    $setting = \Illuminate\Support\Facades\View::getShared('setting');
    $appearance = $appearance ?? config('app.appearance_default', 'light');
    $dashboardUrl = \Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/dashboard');

    $webUser = \Illuminate\Support\Facades\Auth::user();
    $authUser = $webUser ? [
        'user' => $webUser,
        'name' => $webUser->name,
        'email' => $webUser->email,
        'dashboard_url' => $dashboardUrl,
    ] : null;

    $unreadNotifications = $webUser
        ? $webUser->unreadNotifications()->take(10)->get()->map(function ($n) {
            $arr = $n->toArray();
            $arr['href'] = route('notification.show', $n->id);

            return $arr;
        })->toArray()
        : [];

    $notificationData = [
        'unreadNotificationsCount' => count($unreadNotifications),
        'unreadNotifications' => $unreadNotifications,
        'all_notifications_url' => \Illuminate\Support\Facades\Route::has('notification.index')
            ? route('notification.index')
            : '#',
    ];
@endphp

@include('themes.user_default.app.app-sidebar-layout', [
    'menuItems' => $menuItems,
    'footerNavItems' => $footerNavItems,
    'profileNavItems' => array_map($mapItem, $profileNavItems),
    'authUser' => $authUser,
    'notificationData' => $notificationData,
    'breadcrumbs' => $breadcrumbs ?? [],
    'setting' => $setting,
    'appearance' => $appearance,
    'dashboardUrl' => $dashboardUrl,
    'slot' => $slot,
    'head' => $head ?? '',
])
