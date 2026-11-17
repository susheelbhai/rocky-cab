<?php

namespace App\Services\Webpages;

class HeroLcpImage
{
    /**
     * Existing Spatie width conversions. Include a name only when that file exists.
     *
     * @var array<string, int>
     */
    public const WIDTHS = [
        'small' => 320,
        'medium_small' => 480,
        'medium' => 640,
        'medium_large' => 800,
        'large' => 1024,
        'xlarge' => 1920,
    ];

    /**
     * @param  array<string, mixed>  $converted
     */
    public static function srcset(array $converted): ?string
    {
        $parts = [];

        foreach (self::WIDTHS as $name => $width) {
            $url = $converted[$name] ?? null;
            if (is_string($url) && $url !== '') {
                $parts[] = $url.' '.$width.'w';
            }
        }

        return $parts === [] ? null : implode(', ', $parts);
    }

    /**
     * Phone preload: 1024px large, then medium_large, medium, medium_small, small, then the original.
     *
     * @param  array<string, mixed>  $converted
     */
    public static function mobilePreload(array $converted, ?string $original): ?string
    {
        foreach (['large', 'medium_large', 'medium', 'medium_small', 'small'] as $name) {
            $url = $converted[$name] ?? null;
            if (is_string($url) && $url !== '') {
                return $url;
            }
        }

        return self::usableUrl($original);
    }

    /**
     * Desktop preload: 1920px xlarge, otherwise the original.
     *
     * @param  array<string, mixed>  $converted
     */
    public static function desktopPreload(array $converted, ?string $original): ?string
    {
        $xlarge = $converted['xlarge'] ?? null;
        if (is_string($xlarge) && $xlarge !== '') {
            return $xlarge;
        }

        return self::usableUrl($original);
    }

    /**
     * @return array<int, array{href: string, media?: string}>
     */
    public static function preloads(?string $mobile, ?string $desktop): array
    {
        $mobile = self::usableUrl($mobile);
        $desktop = self::usableUrl($desktop);

        if ($mobile === null && $desktop === null) {
            return [];
        }

        if ($mobile !== null && ($desktop === null || $mobile === $desktop)) {
            return [['href' => $mobile]];
        }

        if ($desktop !== null && $mobile === null) {
            return [['href' => $desktop]];
        }

        return [
            ['href' => $mobile, 'media' => '(max-width: 767px)'],
            ['href' => $desktop, 'media' => '(min-width: 768px)'],
        ];
    }

    private static function usableUrl(?string $url): ?string
    {
        return is_string($url) && $url !== '' ? $url : null;
    }
}
