<?php

$menu_webpages_user = include __DIR__.'/menu/webpages/user.php';
$menu_blog_user = include __DIR__.'/menu/blog/user.php';
$menu_service_user = include __DIR__.'/menu/service/user.php';
$menu_pricing_user = include __DIR__.'/menu/pricing/user.php';
$menu_cab_user = include __DIR__.'/menu/cab/user.php';
$menu_dashboard_user = include __DIR__.'/menu/dashboard/user.php';

// Application (task) menu — rendered in the logged-in user sidebar layout.
$mainNavItems = array_merge(
    $menu_dashboard_user['main'] ?? [],
);
$footerNavItems = [];
$profileNavItems = array_merge(
    $menu_dashboard_user['profile'] ?? [],
);

// Public/guest menu — rendered in the guest header layout for public pages.
$guestMenuItems = array_merge(
    $menu_webpages_user['main'] ?? [],
    $menu_cab_user['header'] ?? [],
    $menu_blog_user['main'] ?? [],
    $menu_service_user['header'] ?? [],
    $menu_pricing_user['header'] ?? [],
);
$guestMenuOrder = ['Home', 'About', 'Routes', 'Fleet', 'Services', 'Fares', 'Pricing', 'Blogs', 'FAQ', 'Contact'];
usort($guestMenuItems, function (array $a, array $b) use ($guestMenuOrder): int {
    $rank = fn (array $item): int => ($i = array_search($item['name'], $guestMenuOrder, true)) === false ? count($guestMenuOrder) : $i;

    return $rank($a) <=> $rank($b);
});
$guestProfileItems = [
    ['name' => 'Dashboard', 'routeName' => 'dashboard'],
    ['name' => 'Logout', 'routeName' => 'logout', 'method' => 'post'],
];
$loginRoute = 'login';

return [
    'mainNavItems' => $mainNavItems,
    'footerNavItems' => $footerNavItems,
    'profileNavItems' => $profileNavItems,
    'guestMenuItems' => $guestMenuItems,
    'guestProfileItems' => $guestProfileItems,
    'loginRoute' => $loginRoute,
];
