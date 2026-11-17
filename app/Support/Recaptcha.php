<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;

/**
 * Google reCAPTCHA (v2 checkbox / v3 score) configuration and server-side verification.
 *
 * Driven by `config/setting.php`. Captcha is only active when `enable_captcha` is on
 * AND both the site key and secret for the selected version are configured.
 */
class Recaptcha
{
    /** Request field name posted by the widget. */
    public const FIELD = 'g-recaptcha-response';

    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    public static function isActive(): bool
    {
        return (bool) config('setting.enable_captcha')
            && self::siteKey() !== null
            && self::secret() !== null;
    }

    public static function version(): string
    {
        return config('setting.captcha_version', 'v2') === 'v3' ? 'v3' : 'v2';
    }

    public static function siteKey(): ?string
    {
        $key = self::version() === 'v3'
            ? config('setting.google_captcha_v3_key')
            : config('setting.google_captcha_v2_key');

        return filled($key) ? (string) $key : null;
    }

    /**
     * Public config safe to expose to the frontend (never includes the secret).
     *
     * @return array{enabled: bool, version: string, siteKey: string|null}
     */
    public static function frontendConfig(): array
    {
        $active = self::isActive();

        return [
            'enabled' => $active,
            'version' => self::version(),
            'siteKey' => $active ? self::siteKey() : null,
        ];
    }

    /**
     * Verify a widget token with Google's siteverify endpoint.
     */
    public static function verify(string $token, ?string $ip = null): bool
    {
        if ($token === '' || self::secret() === null) {
            return false;
        }

        $response = Http::asForm()->timeout(10)->post(self::VERIFY_URL, array_filter([
            'secret' => self::secret(),
            'response' => $token,
            'remoteip' => $ip,
        ]));

        if (! $response->successful() || $response->json('success') !== true) {
            return false;
        }

        if (self::version() === 'v3') {
            return (float) $response->json('score', 0) >= (float) config('setting.captcha_v3_threshold', 0.5);
        }

        return true;
    }

    private static function secret(): ?string
    {
        $secret = self::version() === 'v3'
            ? config('setting.google_captcha_v3_secret')
            : config('setting.google_captcha_v2_secret');

        return filled($secret) ? (string) $secret : null;
    }
}
