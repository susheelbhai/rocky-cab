<?php

return [
    'main' => [
        ['name' => 'Dashboard', 'icon' => 'fas fa-tv', 'route' => 'admin.dashboard'],
    ],
    'footer' => [
        ['title' => 'Settings', 'routeName' => 'admin.settings.general', 'icon' => 'settings'],
    ],
    'profile' => [
        ['title' => 'Settings', 'routeName' => 'admin.profile.edit', 'icon' => 'settings'],
        ['title' => 'Log Out', 'routeName' => 'admin.logout', 'icon' => 'log-out', 'method' => 'post'],
    ],
];
