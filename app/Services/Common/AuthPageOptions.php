<?php

namespace App\Services\Common;

use App\Models\Webpages\PageAuth;
use App\Services\Common\Concerns\AbsolutizesMediaUrls;

class AuthPageOptions
{
    use AbsolutizesMediaUrls;

    /**
     * @return array{side_image: ?string, side_image_converted: array<string, string>}
     */
    public function get(): array
    {
        if (! config('features.webpages', false)) {
            return [
                'side_image' => null,
                'side_image_converted' => [],
            ];
        }

        $pageAuth = app(PageAuth::class)::query()->find(1);

        if ($pageAuth === null) {
            return [
                'side_image' => null,
                'side_image_converted' => [],
            ];
        }

        return [
            'side_image' => $this->absoluteMediaUrl($pageAuth->side_image),
            'side_image_converted' => $this->absoluteConvertedUrls($pageAuth->side_image_converted ?? []),
        ];
    }
}
