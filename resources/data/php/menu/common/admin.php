<?php

return [
    'main' => [
        [
            'name' => 'Admin',
            'icon' => 'fas fa-users-cog',
            'children' => [
                ['name' => 'All Admin', 'icon' => 'fas fa-book', 'route' => 'admin.admin.index'],
                ['name' => 'Role', 'icon' => 'fas fa-user-shield', 'route' => 'admin.role.index'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'admin.permission.index'],
            ],
        ],
        ['name' => 'Partner', 'icon' => 'fa-solid fa-people-arrows', 'route' => 'admin.partner.index'],
        [
            'name' => 'Users',
            'icon' => 'fas fa-users',
            'children' => [
                ['name' => 'Customer', 'icon' => 'fas fa-user', 'route' => 'admin.user.index'],
            ],
        ],
        [
            'name' => 'Forms',
            'icon' => 'fas fa-file-alt',
            'children' => [
                ['name' => 'Simple', 'icon' => 'fas fa-book', 'route' => 'admin.forms.simple'],
                ['name' => 'Editor', 'icon' => 'fas fa-edit', 'route' => 'admin.forms.editor'],
                ['name' => 'Date', 'icon' => 'fas fa-calendar', 'route' => 'admin.forms.date'],
                ['name' => 'Select', 'icon' => 'fas fa-list', 'route' => 'admin.forms.select'],
                ['name' => 'File', 'icon' => 'fas fa-file', 'route' => 'admin.forms.file'],
                ['name' => 'Image', 'icon' => 'fas fa-image', 'route' => 'admin.forms.image'],
                ['name' => 'Other', 'icon' => 'fas fa-puzzle-piece', 'route' => 'admin.forms.other'],
                ['name' => 'Wizard', 'icon' => 'fas fa-project-diagram', 'route' => 'admin.forms.wizard'],
            ],
        ],
    ],
];
