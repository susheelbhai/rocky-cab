<?php

use App\Enums\Cab\TripType;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */
    'timezone' => env('APP_TIMEZONE', 'Asia/Kolkata'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache", "array"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],
    'package_development_mode' => (bool) env('PACKAGE_DEVELOPMENT_MODE', false),
    'seeder_env' => env('SEEDER_ENV', 'testing'),
    'watermark' => env('WATERMARK', 1),
    'render_type' => env('APP_RENDER_TYPE', 'inertia'),
    'appearance_default' => env('APP_APPEARANCE', 'light'),
    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID'),
    'facebook_pixel_id' => env('FACEBOOK_PIXEL_ID'),
    'filter_async_threshold' => (int) env('FILTER_ASYNC_THRESHOLD', 50),
    'live_at' => env('LIVE_AT'),
    'country' => env('APP_COUNTRY', 'India'),
    'fare_disclaimer' => env('FARE_DISCLAIMER', 'Fares shown are estimates only. The final fare is confirmed at booking and may vary with tolls, taxes, waiting time and route changes.'),
    'whatsapp_greeting' => env('WHATSAPP_GREETING', 'Hello Rocky Cab, I would like to book a cab.'),
    'cab_trust_points' => [
        ['title' => 'Verified Drivers', 'description' => 'Experienced, background-checked drivers for every trip.'],
        ['title' => 'Clean & Sanitised Cars', 'description' => 'Well-maintained vehicles cleaned before every ride.'],
        ['title' => 'Transparent Fares', 'description' => 'Clear estimates with no hidden charges.'],
        ['title' => '24/7 Support', 'description' => 'Reach us any time by call or WhatsApp.'],
    ],
    'service_subtitle' => env('SERVICE_SUBTITLE', 'Outstation, airport, one-way and event cabs across Bihar and nearby states.'),
    'cab_home_stats' => [
        ['value' => '5000+', 'label' => 'Happy Riders', 'icon' => 'USERS'],
        ['value' => '50+', 'label' => 'Routes Covered', 'icon' => 'MAP_PIN'],
        ['value' => '5+', 'label' => 'Years on the Road', 'icon' => 'AWARD'],
        ['value' => '24/7', 'label' => 'Booking Support', 'icon' => 'CLOCK'],
    ],
    'cab_how_it_works' => [
        ['title' => 'Choose Your Route', 'description' => 'Enter pickup and drop city, travel date and trip type.'],
        ['title' => 'Pick a Vehicle', 'description' => 'Select a hatchback, sedan, SUV or tempo traveller that fits your group.'],
        ['title' => 'Confirm by Call or WhatsApp', 'description' => 'Our team confirms the fare and shares driver details before pickup.'],
    ],
    'cab_home_cta' => [
        'heading' => 'Ready for your next trip?',
        'description' => 'Call or WhatsApp us for an instant fare quote. Cabs available 24/7 across Bihar.',
    ],
    'cab_trip_types' => TripType::options(),
];
