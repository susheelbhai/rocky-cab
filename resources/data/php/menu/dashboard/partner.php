<?php

return [
    'main' => [
        ['name' => 'Dashboard', 'icon' => 'fas fa-tv', 'route' => 'partner.dashboard'],
    ],
    'profile' => [
        ['title' => 'Settings', 'routeName' => 'partner.profile.edit', 'icon' => 'settings'],
        ['title' => 'Log Out', 'routeName' => 'partner.logout', 'icon' => 'log-out', 'method' => 'post'],
    ],
];
