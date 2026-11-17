<?php

$menu_dashboard_partner = include __DIR__ . '/menu/dashboard/partner.php';

$mainNavItems = array_merge(
    $menu_dashboard_partner['main'] ?? [],
);
$footerNavItems = [];
$profileNavItems = array_merge(
    $menu_dashboard_partner['profile'] ?? [],
);

return [
    'mainNavItems' => $mainNavItems,
    'footerNavItems' => $footerNavItems,
    'profileNavItems' => $profileNavItems,
];
