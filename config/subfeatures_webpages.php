<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Webpages Sub-Feature Toggles (Role-Based)
    |--------------------------------------------------------------------------
    |
    | Control individual sections per role.
    | 'admin' = can manage in admin panel
    | 'user'  = visible on the public website
    |
    */

    'team' => [
        'admin' => env('FEATURE_WEBPAGES_TEAM_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_TEAM_USER', true),
    ],

    'testimonial' => [
        'admin' => env('FEATURE_WEBPAGES_TESTIMONIAL_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_TESTIMONIAL_USER', true),
    ],

    'portfolio' => [
        'admin' => env('FEATURE_WEBPAGES_PORTFOLIO_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_PORTFOLIO_USER', true),
    ],

    'faq' => [
        'admin' => env('FEATURE_WEBPAGES_FAQ_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_FAQ_USER', true),
    ],

    'gallery' => [
        'admin' => env('FEATURE_WEBPAGES_GALLERY_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_GALLERY_USER', true),
    ],

    'newsletter' => [
        'admin' => env('FEATURE_WEBPAGES_NEWSLETTER_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_NEWSLETTER_USER', true),
    ],

    'important_links' => [
        'admin' => env('FEATURE_WEBPAGES_IMPORTANT_LINKS_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_IMPORTANT_LINKS_USER', true),
    ],

    'user_query' => [
        'admin' => env('FEATURE_WEBPAGES_USER_QUERY_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_USER_QUERY_USER', true),
    ],

    'marquee' => [
        'admin' => env('FEATURE_WEBPAGES_MARQUEE_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_MARQUEE_USER', true),
    ],

    'hero_slider' => [
        'admin' => env('FEATURE_WEBPAGES_HERO_SLIDER_ADMIN', true),
        'user' => env('FEATURE_WEBPAGES_HERO_SLIDER_USER', true),
    ],

];
