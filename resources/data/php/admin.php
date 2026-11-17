<?php

$menu_dashboard_admin = include __DIR__.'/menu/dashboard/admin.php';
$menu_webpages_admin = include __DIR__.'/menu/webpages/admin.php';
$menu_blog_admin = include __DIR__.'/menu/blog/admin.php';
$menu_service_admin = include __DIR__.'/menu/service/admin.php';
$menu_common_admin = include __DIR__.'/menu/common/admin.php';
$menu_pricing_admin = include __DIR__.'/menu/pricing/admin.php';
$menu_cab_admin = include __DIR__.'/menu/cab/admin.php';

$mainNavItems = array_merge(
    $menu_dashboard_admin['main'] ?? [],
    $menu_webpages_admin['main'] ?? [],
    $menu_blog_admin['main'] ?? [],
    $menu_service_admin['main'] ?? [],
    $menu_common_admin['main'] ?? [],
    $menu_cab_admin['main'] ?? [],
    $menu_pricing_admin['main'] ?? [],
);
$footerNavItems = array_merge(
    $menu_dashboard_admin['footer'] ?? [],
);
$profileNavItems = array_merge(
    $menu_dashboard_admin['profile'] ?? [],
);

return [
    'mainNavItems' => $mainNavItems,
    'footerNavItems' => $footerNavItems,
    'profileNavItems' => $profileNavItems,
];
