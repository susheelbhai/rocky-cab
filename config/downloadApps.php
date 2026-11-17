<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Download Apps
    |--------------------------------------------------------------------------
    |
    | Apps listed on the public /download-app page. Add one entry per app
    | (e.g. different apps for customers, distributors, admins). Each entry
    | has a display name and its Google Play / App Store links.
    |
    | Leave a platform link empty ('') to hide that platform for that app.
    | An app with BOTH links empty is skipped entirely on the page.
    |
    */

    'apps' => [
        [
            'name' => 'Customer App',
            'play_store' => '',
            'app_store' => '',
        ],
        [
            'name' => 'Distributor App',
            'play_store' => '',
            'app_store' => '',
        ],
        [
            'name' => 'Admin App',
            'play_store' => '',
            'app_store' => '',
        ],
    ],

];
