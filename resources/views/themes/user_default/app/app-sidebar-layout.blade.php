{{--
    User Default App Sidebar Layout
    Mirrors: resources/js/themes/user_default/app/app-sidebar-layout.tsx

    Same shell as admin_default sidebar, including the notification bell.
    Logo links to the authenticated user dashboard.
--}}
@include('themes.admin_default.app.app-sidebar-layout', [
    'showNotifications' => true,
    'dashboardUrl' => $dashboardUrl ?? (\Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/dashboard')),
    'menuItems' => $menuItems ?? [],
    'footerNavItems' => $footerNavItems ?? [],
    'profileNavItems' => $profileNavItems ?? [],
    'authUser' => $authUser ?? null,
    'notificationData' => $notificationData ?? [],
    'breadcrumbs' => $breadcrumbs ?? [],
    'setting' => $setting ?? null,
    'appearance' => $appearance ?? config('app.appearance_default', 'light'),
    'title' => $title ?? config('app.name'),
    'slot' => $slot,
    'head' => $head ?? '',
])
