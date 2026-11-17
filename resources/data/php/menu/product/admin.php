<?php

return [
    'main' => [
        [
            'name' => 'Product',
            'icon' => 'fas fa-box',
            'children' => [
                ['name' => 'Products Category', 'icon' => 'fas fa-folder-tree', 'route' => 'admin.product_category.index'],
                ['name' => 'All Products', 'icon' => 'fas fa-box', 'route' => 'admin.product.index'],
                ['name' => 'Product Enquiry', 'icon' => 'fas fa-comments', 'route' => 'admin.productEnquiry.index'],
            ],
        ],
    ],
];
