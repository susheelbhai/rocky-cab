<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Throwable;

final class ComingSoon
{
    public static function isActive(): bool
    {
        $goesLiveAt = self::goesLiveAt();

        if ($goesLiveAt === null) {
            return false;
        }

        return now()->lt($goesLiveAt);
    }

    public static function formattedLiveAt(): ?string
    {
        $goesLiveAt = self::goesLiveAt();

        if ($goesLiveAt === null) {
            return null;
        }

        return $goesLiveAt->timezone((string) config('app.timezone'))->format('d M Y, h:i A');
    }

    public static function isoLiveAt(): ?string
    {
        return self::goesLiveAt()?->toIso8601String();
    }

    /**
     * @return array{
     *     appName: string,
     *     logoMark: string,
     *     logoUrl: string|null,
     *     heading: string,
     *     badge: string,
     *     subtitle: string,
     *     copyright: string,
     *     liveAt: string|null,
     *     liveAtIso: string|null,
     *     newsletterUrl: string|null,
     *     notifyPlaceholder: string,
     *     notifyButton: string
     * }
     */
    public static function pageData(): array
    {
        $appName = (string) config('app.name');
        $newsletterEnabled = config('features.webpages', false)
            && config('subfeatures_webpages.newsletter.user', true)
            && Route::has('newsletter');

        return [
            'appName' => $appName,
            'logoMark' => mb_strtoupper(mb_substr($appName, 0, 1)) ?: '✦',
            'logoUrl' => self::logoUrl(),
            'heading' => (string) config('app.coming_soon_heading', 'Coming Soon'),
            'badge' => (string) config('app.coming_soon_badge', 'Something New Is Coming'),
            'subtitle' => (string) config('app.coming_soon_subtitle', "We're working on something exciting. Our new website is almost ready. Stay tuned for the big launch!"),
            'copyright' => '© '.now()->year.' '.$appName.'. All rights reserved.',
            'liveAt' => self::formattedLiveAt(),
            'liveAtIso' => self::isoLiveAt(),
            'newsletterUrl' => $newsletterEnabled ? route('newsletter') : null,
            'notifyPlaceholder' => (string) config('app.coming_soon_notify_placeholder', 'Enter your email address'),
            'notifyButton' => (string) config('app.coming_soon_notify_button', 'Notify Me'),
        ];
    }

    private static function logoUrl(): ?string
    {
        $branding = [];

        if (config('features.common', false) || config('features.dashboard', false)) {
            $branding = app('App\\Services\\Common\\WebsiteBrandingOptions')->get();
        }

        foreach ([
            $branding['dark_logo'] ?? null,
            $branding['square_dark_logo'] ?? null,
            $branding['light_logo'] ?? null,
            $branding['square_light_logo'] ?? null,
            config('app.dark_logo'),
            config('app.square_dark_logo'),
            config('app.light_logo'),
            config('app.square_light_logo'),
        ] as $url) {
            if (filled($url)) {
                return (string) $url;
            }
        }

        return null;
    }

    public static function goesLiveAt(): ?Carbon
    {
        $liveAt = config('app.live_at');

        if (blank($liveAt)) {
            return null;
        }

        try {
            if (is_numeric($liveAt)) {
                return Carbon::createFromTimestamp((int) $liveAt, (string) config('app.timezone'));
            }

            return Carbon::parse((string) $liveAt, (string) config('app.timezone'));
        } catch (Throwable) {
            return null;
        }
    }
}
