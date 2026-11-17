<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Horizon
    |--------------------------------------------------------------------------
    |
    | Horizon is installed with the kit but stays off until a project switches
    | to Redis queues. Debugbar and Telescope use their own env keys.
    |
    | The dashboard is limited to admins whose email is listed here. Defaults
    | to ADMIN_MAIL (admin@example.com). Add more via HORIZON_ALLOWED_EMAILS
    | as a comma-separated list.
    |
    */

    'horizon_enabled' => (bool) env('HORIZON_ENABLED', false),

    'horizon_emails' => array_values(array_unique(array_filter(array_map(
        trim(...),
        [
            (string) env('ADMIN_MAIL', 'admin@example.com'),
            ...explode(',', (string) env('HORIZON_ALLOWED_EMAILS', '')),
        ],
    )))),

];
