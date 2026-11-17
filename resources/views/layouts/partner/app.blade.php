{{--
    Partner App Layout
    Mirrors: resources/js/layouts/partner/app-layout.tsx
--}}
@php
    $navData = include resource_path('data/php/partner.php');
    // Nav data files export `sidebarMenu` (group/items structure the sidebar theme renders).
    // Fall back to `mainNavItems` for any older data file shape.
    $mainNavItems = \App\Support\Subfeatures::filterMenu($navData['sidebarMenu'] ?? ($navData['mainNavItems'] ?? []));
    $footerNavItems = \App\Support\Subfeatures::filterMenu($navData['footerNavItems'] ?? []);
    $profileNavItems = \App\Support\Subfeatures::filterMenu($navData['profileNavItems'] ?? []);

    // Map 'name' → 'title' recursively
    $mapItem = function ($item) use (&$mapItem) {
        if (isset($item['name']) && !isset($item['title'])) {
            $item['title'] = $item['name'];
        }
        if (!empty($item['items'])) {
            $item['items'] = array_map($mapItem, $item['items']);
        }
        if (!empty($item['children'])) {
            $item['children'] = array_map($mapItem, $item['children']);
        }
        if (!empty($item['sub_groups'])) {
            foreach ($item['sub_groups'] as &$sub) {
                if (!empty($sub['children'])) {
                    $sub['children'] = array_map($mapItem, $sub['children']);
                }
            }
        }
        return $item;
    };
    $menuItems = array_map($mapItem, $mainNavItems);

    $setting = \Illuminate\Support\Facades\View::getShared('setting');
    $appearance = $appearance ?? config('app.appearance_default', 'light');
    $dashboardUrl = route('partner.dashboard');

    $partnerUser = \Illuminate\Support\Facades\Auth::guard('partner')->user();
    $authUser = $partnerUser ? [
        'user' => $partnerUser,
        'name' => $partnerUser->name,
        'email' => $partnerUser->email,
    ] : null;

    $unreadNotifications = $partnerUser
        ? $partnerUser->unreadNotifications()->take(10)->get()->map(function ($n) {
            $arr = $n->toArray();
            $arr['href'] = route('partner.notification.show', $n->id);
            return $arr;
        })->toArray()
        : [];

    $notificationData = [
        'unreadNotificationsCount' => count($unreadNotifications),
        'unreadNotifications' => $unreadNotifications,
        'all_notifications_url' => route('partner.notification.index'),
    ];
@endphp

@include('themes.admin_default.app.app-sidebar-layout', [
    'menuItems' => $menuItems,
    'footerNavItems' => $footerNavItems,
    'profileNavItems' => $profileNavItems,
    'authUser' => $authUser,
    'notificationData' => $notificationData,
    'breadcrumbs' => $breadcrumbs ?? [],
    'setting' => $setting,
    'appearance' => $appearance,
    'dashboardUrl' => $dashboardUrl,
    'slot' => $slot,
    'head' => $head ?? '',
])
