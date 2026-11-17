<?php

return [
    'main' => [
        [
            'name' => 'Services',
            'icon' => 'fas fa-server',
            'children' => [
                ['name' => 'All Services', 'icon' => 'fas fa-list', 'route' => 'admin.service.index'],
                ['name' => 'Create Services', 'icon' => 'fas fa-plus', 'route' => 'admin.service.create'],
            ],
        ],
    ],
];
