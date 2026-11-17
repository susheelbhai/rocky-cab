<?php

namespace App\Support;

use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class NotificationLinkResolver
{
    /**
     * @param  array<string, mixed>  $data
     * @return array{screen: string|null, params: array<string, mixed>}
     */
    public static function destination(array $data): array
    {
        if (isset($data['screen']) && is_string($data['screen'])) {
            return [
                'screen' => $data['screen'],
                'params' => (array) ($data['params'] ?? []),
            ];
        }

        if (isset($data['route']) && is_string($data['route'])) {
            return [
                'screen' => $data['route'],
                'params' => (array) ($data['params'] ?? []),
            ];
        }

        $legacyUrl = $data['url'] ?? null;
        if (is_string($legacyUrl) && $legacyUrl !== '') {
            $fromUrl = self::destinationFromUrl($legacyUrl);
            if ($fromUrl !== null) {
                return $fromUrl;
            }
        }

        return [
            'screen' => null,
            'params' => [],
        ];
    }

    /**
     * @return array{screen: string, params: array<string, mixed>}|null
     */
    public static function destinationFromUrl(string $url): ?array
    {
        if (! app()->bound('router')) {
            return null;
        }

        try {
            $request = Request::create($url);
            $route = app('router')->getRoutes()->match($request);
            $name = $route->getName();

            if (! is_string($name) || $name === '') {
                return null;
            }

            return [
                'screen' => $name,
                'params' => $route->parameters(),
            ];
        } catch (NotFoundHttpException|MethodNotAllowedHttpException) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function url(array $data): ?string
    {
        $externalUrl = $data['external_url'] ?? null;
        if (is_string($externalUrl) && $externalUrl !== '') {
            return $externalUrl;
        }

        $destination = self::destination($data);

        if ($destination['screen'] !== null) {
            try {
                return route($destination['screen'], $destination['params']);
            } catch (\Throwable) {
                return is_string($legacyUrl = ($data['url'] ?? null)) && $legacyUrl !== '' ? $legacyUrl : null;
            }
        }

        $legacyUrl = $data['url'] ?? null;

        return is_string($legacyUrl) && $legacyUrl !== '' ? $legacyUrl : null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function forApi(array $data): array
    {
        $destination = self::destination($data);
        $result = $data;

        unset($result['url'], $result['route'], $result['external_url']);

        $result['screen'] = $destination['screen'];
        $result['params'] = $destination['params'];

        return $result;
    }
}
