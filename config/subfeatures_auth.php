<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Auth Sub-Feature Toggles (Role-Based)
    |--------------------------------------------------------------------------
    |
    | Auth extras are off until explicitly enabled per role.
    |
    */

    'two_factor' => [
        'user' => env('FEATURE_AUTH_TWO_FACTOR_USER', false),
        'admin' => env('FEATURE_AUTH_TWO_FACTOR_ADMIN', false),
        'partner' => env('FEATURE_AUTH_TWO_FACTOR_PARTNER', false),
        'dealer' => env('FEATURE_AUTH_TWO_FACTOR_DEALER', false),
        'distributor' => env('FEATURE_AUTH_TWO_FACTOR_DISTRIBUTOR', false),
        'technician' => env('FEATURE_AUTH_TWO_FACTOR_TECHNICIAN', false),
    ],

    'email_verification' => [
        'user' => env('FEATURE_AUTH_EMAIL_VERIFICATION_USER', false),
        'admin' => env('FEATURE_AUTH_EMAIL_VERIFICATION_ADMIN', false),
        'partner' => env('FEATURE_AUTH_EMAIL_VERIFICATION_PARTNER', false),
        'dealer' => env('FEATURE_AUTH_EMAIL_VERIFICATION_DEALER', false),
        'distributor' => env('FEATURE_AUTH_EMAIL_VERIFICATION_DISTRIBUTOR', false),
        'technician' => env('FEATURE_AUTH_EMAIL_VERIFICATION_TECHNICIAN', false),
    ],

];
