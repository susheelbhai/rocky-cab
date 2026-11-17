<?php

namespace App\Traits;

trait BuildsAbsoluteAppUrl
{
    /**
     * Build an absolute URL using APP_URL, ignoring the current request host.
     *
     * Required for emails triggered via API (e.g. mobile apps hitting a LAN IP).
     */
    protected function absoluteAppUrl(string $path): string
    {
        return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }
}
