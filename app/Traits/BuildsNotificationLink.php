<?php

namespace App\Traits;

trait BuildsNotificationLink
{
    /**
     * @param  array<string, mixed>  $params
     * @return array{screen: string, params: array<string, mixed>}
     */
    protected function notificationLink(string $screen, array $params = []): array
    {
        return [
            'screen' => $screen,
            'params' => $params,
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{screen: string, params: array<string, mixed>, external_url: string}
     */
    protected function notificationDownloadLink(string $screen, array $params, string $externalUrl): array
    {
        return [
            'screen' => $screen,
            'params' => $params,
            'external_url' => $externalUrl,
        ];
    }
}
