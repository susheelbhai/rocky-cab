<?php

return [
    'main' => [
        [
            'name' => 'Projects',
            'icon' => 'fab fa-pagelines',
            'children' => [
                ['name' => 'All Projects', 'icon' => 'fas fa-diagram-project', 'route' => 'admin.project.index'],
                ['name' => 'Create Projects', 'icon' => 'fas fa-plus', 'route' => 'admin.project.create'],
            ],
        ],
    ],
];
