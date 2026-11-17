<?php

use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;
use App\Services\Cab\CabSitemapUrls;
use Illuminate\Support\Facades\Route;

/**
 * Feature: rocky-cab-website, Property 14: Sitemap contains exactly the active routes and vehicles
 *
 * **Validates: Requirements 16.3, 16.4**
 */
beforeEach(function () {
    if (! Route::has('cab.routes.show')) {
        Route::get('/test-cab/routes/{slug}', fn () => 'ok')->name('cab.routes.show');
    }
    if (! Route::has('cab.fleet.show')) {
        Route::get('/test-cab/fleet/{slug}', fn () => 'ok')->name('cab.fleet.show');
    }
    app('router')->getRoutes()->refreshNameLookups();
});

test('sitemap urls equal exactly the detail urls of active routes and active vehicles', function () {
    mt_srand(20260614);
    $counter = 0;

    for ($iteration = 0; $iteration < 40; $iteration++) {
        CabRoute::query()->delete();
        Vehicle::query()->delete();

        $expected = [];
        $inactive = [];

        for ($i = mt_rand(0, 6); $i > 0; $i--) {
            $active = mt_rand(0, 1);
            $route = CabRoute::factory()->create([
                'slug' => 'route-'.(++$counter),
                'is_active' => $active,
            ]);
            $url = route('cab.routes.show', $route->slug);
            $active ? $expected[] = $url : $inactive[] = $url;
        }

        for ($i = mt_rand(0, 6); $i > 0; $i--) {
            $active = mt_rand(0, 1);
            $vehicle = Vehicle::factory()->create([
                'slug' => 'vehicle-'.(++$counter),
                'is_active' => $active,
            ]);
            $url = route('cab.fleet.show', $vehicle->slug);
            $active ? $expected[] = $url : $inactive[] = $url;
        }

        $actual = [];
        foreach ((new CabSitemapUrls)->urls() as $tag) {
            $actual[] = $tag->url;
        }

        expect($actual)->toHaveCount(count($expected));
        expect(collect($actual)->sort()->values()->all())->toBe(collect($expected)->sort()->values()->all());
        expect(array_intersect($actual, $inactive))->toBe([]);
    }
});
