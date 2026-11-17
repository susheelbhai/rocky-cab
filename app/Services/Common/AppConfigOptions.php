<?php

namespace App\Services\Common;

class AppConfigOptions
{
    /**
     * Native-relevant keys from config/app.php (no secrets, no server-only tooling).
     *
     * @return array{
     *     name: mixed,
     *     url: mixed,
     *     timezone: mixed,
     *     locale: mixed,
     *     fallback_locale: mixed,
     *     appearance_default: mixed,
     *     filter_async_threshold: int,
     *     watermark: mixed,
     *     google_analytics_id: mixed,
     *     facebook_pixel_id: mixed
     * }
     */
    public function forNative(): array
    {
        return [
            'name' => config('app.name'),
            'url' => config('app.url'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
            'fallback_locale' => config('app.fallback_locale'),
            'appearance_default' => config('app.appearance_default'),
            'filter_async_threshold' => (int) config('app.filter_async_threshold', 50),
            'watermark' => config('app.watermark'),
            'google_analytics_id' => config('app.google_analytics_id'),
            'facebook_pixel_id' => config('app.facebook_pixel_id'),
        ];
    }
}
