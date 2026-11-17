<?php

return [
    'main' => [
        ['name' => 'Dashboard', 'icon' => 'fas fa-tv', 'route' => 'dashboard'],
    ],
    'profile' => [
        ['name' => 'Dashboard', 'icon' => 'fas fa-tv', 'routeName' => 'dashboard'],
        ['name' => 'Profile', 'icon' => 'fas fa-user', 'routeName' => 'profile.show'],
        ['name' => 'Two-Factor Auth', 'icon' => 'fas fa-shield-alt', 'routeName' => 'two-factor.show', 'subfeature' => 'auth.two_factor.user'],
        ['name' => 'Logout', 'icon' => 'fas fa-sign-out-alt', 'routeName' => 'logout', 'method' => 'post'],
    ],
];
