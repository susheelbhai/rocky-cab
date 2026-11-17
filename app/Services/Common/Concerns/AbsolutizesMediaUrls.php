<?php

namespace App\Services\Common\Concerns;

use App\Traits\BuildsAbsoluteAppUrl;

trait AbsolutizesMediaUrls
{
    use BuildsAbsoluteAppUrl;

    private function absoluteMediaUrl(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return $url;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return $this->absoluteAppUrl($url);
    }

    /**
     * @param  array<string, string>  $urls
     * @return array<string, string>
     */
    private function absoluteConvertedUrls(array $urls): array
    {
        $absolute = [];

        foreach ($urls as $name => $url) {
            $absolute[$name] = $this->absoluteMediaUrl($url) ?? $url;
        }

        return $absolute;
    }
}
