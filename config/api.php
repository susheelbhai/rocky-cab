<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the JSON API layer. These values control response
    | formatting, rate limiting, and pagination defaults.
    |
    */

    'frontend_keys' => [
        'submitUrl',
        'canResetPassword',
        'breadcrumbs',
        'status',
    ],

    'rate_limits' => [
        'general' => 60,       // requests per minute per token
        'auth' => 5,           // requests per minute per IP for auth endpoints
    ],

    'per_page_max' => 100,
    'per_page_default' => 15,

];
