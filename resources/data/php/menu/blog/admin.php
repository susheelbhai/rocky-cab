<?php

return [
    'main' => [
        [
            'name' => 'Blogs',
            'icon' => 'fas fa-blog',
            'children' => [
                ['name' => 'All Blog', 'icon' => 'fas fa-book-open', 'route' => 'admin.blog.index'],
                ['name' => 'Create Blog', 'icon' => 'fas fa-pen-to-square', 'route' => 'admin.blog.create'],
            ],
        ],
    ],
];
