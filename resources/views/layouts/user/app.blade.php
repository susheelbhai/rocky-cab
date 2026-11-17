{{--
    User App Layout
    Mirrors: resources/js/layouts/user/app-layout.tsx

    Loads user menu data from data/php/user.php,
    then includes the guest_default header layout.
--}}
@php
    $navData = include resource_path('data/php/user.php');
    $navLinks = \App\Support\Subfeatures::filterMenu($navData['guestMenuItems'] ?? []);
    $profileNavItems = \App\Support\Subfeatures::filterMenu($navData['guestProfileItems'] ?? []);
    $loginRoute = $navData['loginRoute'] ?? 'login';
@endphp

@include('themes.guest_default.app.app-header-layout', [
    'navLinks' => $navLinks,
    'profileNavItems' => $profileNavItems,
    'loginRoute' => $loginRoute,
    'slot' => $slot,
    'head' => $head ?? '',
])
