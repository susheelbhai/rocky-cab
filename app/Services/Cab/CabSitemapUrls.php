<?php

namespace App\Services\Cab;

use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Tags\Url;

class CabSitemapUrls
{
    /**
     * @return iterable<Url>
     */
    public function urls(): iterable
    {
        if (Route::has('cab.routes.show')) {
            foreach (CabRoute::query()->whereIsActive(1)->orderBy('id')->cursor() as $cabRoute) {
                yield Url::create(route('cab.routes.show', $cabRoute->slug))
                    ->setLastModificationDate($cabRoute->updated_at);
            }
        }

        if (Route::has('cab.fleet.show')) {
            foreach (Vehicle::query()->whereIsActive(1)->orderBy('id')->cursor() as $vehicle) {
                yield Url::create(route('cab.fleet.show', $vehicle->slug))
                    ->setLastModificationDate($vehicle->updated_at);
            }
        }
    }
}
