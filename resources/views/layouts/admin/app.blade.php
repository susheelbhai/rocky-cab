{{--
    Admin App Layout
    Mirrors: resources/js/layouts/admin/app-layout.tsx
--}}
@php
    $navData = include resource_path('data/php/admin.php');
    // Nav data files export `sidebarMenu` (group/items structure the sidebar theme renders).
    // Fall back to `mainNavItems` for any older data file shape.
    $mainNavItems = \App\Support\Subfeatures::filterMenu($navData['sidebarMenu'] ?? ($navData['mainNavItems'] ?? []));
    $footerNavItems = \App\Support\Subfeatures::filterMenu($navData['footerNavItems'] ?? []);
    $profileNavItems = \App\Support\Subfeatures::filterMenu($navData['profileNavItems'] ?? []);

    // Map 'name' → 'title' recursively to match sidebar-menu-item.blade.php expectations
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
    $dashboardUrl = route('admin.dashboard');

    // Auth user + notifications (mirrors TSX admin layout)
    $adminUser = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $authUser = $adminUser ? [
        'user' => $adminUser,
        'name' => $adminUser->name,
        'email' => $adminUser->email,
    ] : null;

    $unreadNotifications = $adminUser
        ? $adminUser->unreadNotifications()->take(10)->get()->map(function ($n) {
            $arr = $n->toArray();
            $arr['href'] = route('admin.notification.show', $n->id);
            return $arr;
        })->toArray()
        : [];

    $notificationData = [
        'unreadNotificationsCount' => count($unreadNotifications),
        'unreadNotifications' => $unreadNotifications,
        'all_notifications_url' => route('admin.notification.index'),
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
