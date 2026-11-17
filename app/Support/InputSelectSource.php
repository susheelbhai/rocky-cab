<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class InputSelectSource
{
    public static function threshold(): int
    {
        return (int) config('app.filter_async_threshold', 50);
    }

    /**
     * Cheap check: does at least one row exist past the threshold?
     * Avoids a full COUNT(*) on large tables.
     */
    public static function exceedsThreshold(EloquentBuilder|QueryBuilder $query): bool
    {
        return (clone $query)
            ->offset(self::threshold())
            ->limit(1)
            ->exists();
    }

    /**
     * Resolve a search endpoint by route name, returning null when the route is
     * not registered. Keeps callers safe when the owning feature is unpublished.
     *
     * When the current request is JSON API (`render_type=json`), prefers the
     * `api.{route}` twin (and the reverse when an `api.*` name is passed) so
     * the same InputSelectSource builder works for Inertia and native.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function searchUrl(string $routeName, array $parameters = []): ?string
    {
        foreach (self::searchUrlCandidates($routeName) as $candidate) {
            if (Route::has($candidate)) {
                return route($candidate, $parameters);
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function searchUrlCandidates(string $routeName): array
    {
        if (str_starts_with($routeName, 'api.')) {
            $apiName = $routeName;
            $webName = substr($routeName, 4);
        } else {
            $webName = $routeName;
            $apiName = 'api.'.$routeName;
        }

        $preferApi = request()->attributes->get('render_type') === 'json';

        return array_values(array_unique($preferApi ? [$apiName, $webName] : [$webName, $apiName]));
    }

    /**
     * Build an input select-source payload for the frontend.
     *
     * Sync mode (!useAsync): `{ options, value, selectedOption }`
     * Async mode (useAsync + searchUrl): `{ searchUrl, options?, value, selectedOption }`
     *
     * @param  array<int, array{label: string, value: string}>|Collection<int, array{label: string, value: string}>|Closure():(array<int, array{label: string, value: string}>|Collection<int, array{label: string, value: string}>)  $options
     * @param  array<int, array{label: string, value: string}>  $staticOptions  Always included in async mode (e.g. All / Direct)
     * @param  array{label: string, value: string}|null  $selectedOption
     * @return array{
     *     options?: array<int, array{label: string, value: string}>,
     *     searchUrl?: string,
     *     value: string,
     *     selectedOption: array{label: string, value: string}|null
     * }
     */
    public static function make(
        bool $useAsync,
        array|Collection|Closure $options,
        ?string $searchUrl = null,
        array $staticOptions = [],
        string $value = '',
        ?array $selectedOption = null,
    ): array {
        if ($useAsync && filled($searchUrl)) {
            $payload = [
                'searchUrl' => $searchUrl,
                'value' => $value,
                'selectedOption' => $selectedOption,
            ];

            if ($staticOptions !== []) {
                $payload['options'] = array_values($staticOptions);
            }

            return $payload;
        }

        $resolved = $options instanceof Closure ? $options() : $options;
        $resolved = $resolved instanceof Collection
            ? $resolved->values()->all()
            : array_values($resolved);

        return [
            'options' => $resolved,
            'value' => $value,
            'selectedOption' => $selectedOption,
        ];
    }
}
