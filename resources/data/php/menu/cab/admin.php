<?php

return [
    'main' => [
        [
            'name' => 'Cab',
            'icon' => 'fas fa-taxi',
            'subfeature' => 'features.cab',
            'children' => [
                ['name' => 'Booking Enquiries', 'icon' => 'fas fa-clipboard-list', 'route' => 'admin.cab.enquiries.index'],
                ['name' => 'Routes', 'icon' => 'fas fa-route', 'route' => 'admin.cab.routes.index'],
                ['name' => 'Cities', 'icon' => 'fas fa-location-dot', 'route' => 'admin.cab.cities.index'],
                ['name' => 'Vehicles', 'icon' => 'fas fa-car', 'route' => 'admin.cab.vehicles.index'],
            ],
        ],
    ],
];
