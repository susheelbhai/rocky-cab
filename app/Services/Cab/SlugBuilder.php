<?php

namespace App\Services\Cab;

use Illuminate\Support\Str;

final class SlugBuilder
{
    /**
     * Builds a unique, URL-safe slug "{pickup}-to-{drop}".
     *
     * @param  callable(string): bool  $exists  Returns true when the slug is already used.
     */
    public static function forRoute(string $pickup, string $drop, callable $exists): string
    {
        $base = Str::slug($pickup.' to '.$drop);

        if ($base === '') {
            $base = 'route';
        }

        $slug = $base;
        $suffix = 2;

        while ($exists($slug)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
