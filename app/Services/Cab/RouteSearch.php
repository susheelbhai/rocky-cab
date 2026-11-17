<?php

namespace App\Services\Cab;

use App\Models\Cab\CabRoute;
use Illuminate\Database\Eloquent\Builder;

final class RouteSearch
{
    /**
     * Active routes whose pickup or drop city name contains the term.
     *
     * @return Builder<CabRoute>
     */
    public function query(?string $term): Builder
    {
        $query = CabRoute::query()
            ->whereIsActive(1)
            ->with(['pickupCity', 'dropCity'])
            ->orderBy('sort_order')
            ->latest('id');

        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $pattern = '%'.addcslashes($term, '%_\\').'%';
        $driver = $query->getConnection()->getDriverName();
        $like = in_array($driver, ['mysql', 'mariadb'], true)
            ? 'name like ?'
            : "name like ? escape '\\'";

        return $query->where(function (Builder $outer) use ($like, $pattern): void {
            $outer->whereHas('pickupCity', fn (Builder $city) => $city->whereRaw($like, [$pattern]))
                ->orWhereHas('dropCity', fn (Builder $city) => $city->whereRaw($like, [$pattern]));
        });
    }
}
