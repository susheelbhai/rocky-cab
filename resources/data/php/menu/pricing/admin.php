<?php

return [
    'main' => [
        [
            'name' => 'Pricing',
            'subfeature' => 'features.pricing',
            'icon' => 'fas fa-dollar-sign',
            'children' => [
                ['name' => 'Categories', 'icon' => 'fas fa-folder-tree', 'route' => 'admin.pricing-category.index'],
                ['name' => 'Sub-Categories', 'icon' => 'fas fa-list', 'route' => 'admin.pricing-sub-category.index'],
                ['name' => 'Plans', 'icon' => 'fas fa-tag', 'route' => 'admin.pricing-plan.index'],
                ['name' => 'Orders', 'icon' => 'fas fa-bag-shopping', 'route' => 'admin.pricing-order.index'],
            ],
        ],
    ],
];
