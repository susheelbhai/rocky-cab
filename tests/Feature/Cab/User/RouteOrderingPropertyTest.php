<?php

use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Services\Cab\RouteSearch;

/**
 * Feature: rocky-cab-website, Property 4: Route ordering
 *
 * **Validates: Requirements 4.2**
 */
test('routes are ordered by sort_order asc then id desc and inactive routes are excluded', function () {
    mt_srand(20260604);
    $service = new RouteSearch;
    $slug = 0;

    for ($iteration = 0; $iteration < 60; $iteration++) {
        CabRoute::query()->delete();
        CabCity::query()->delete();

        $cities = [];
        for ($i = 0, $n = mt_rand(2, 5); $i < $n; $i++) {
            $cities[] = CabCity::factory()->create(['slug' => 'city-'.(++$slug)]);
        }

        $pairs = [];
        $expected = [];
        for ($i = 0, $n = mt_rand(1, 12); $i < $n; $i++) {
            $pickup = $cities[mt_rand(0, count($cities) - 1)];
            $drop = $cities[mt_rand(0, count($cities) - 1)];
            if (isset($pairs[$pickup->id.'-'.$drop->id])) {
                continue;
            }
            $pairs[$pickup->id.'-'.$drop->id] = true;

            $route = CabRoute::factory()->create([
                'pickup_city_id' => $pickup->id,
                'drop_city_id' => $drop->id,
                'slug' => 'route-'.(++$slug),
                'sort_order' => mt_rand(0, 4),
                'is_active' => mt_rand(0, 3) === 0 ? 0 : 1,
            ]);

            if ($route->is_active) {
                $expected[] = ['sort_order' => $route->sort_order, 'id' => $route->id];
            }
        }

        usort($expected, fn (array $a, array $b) => [$a['sort_order'], $b['id']] <=> [$b['sort_order'], $a['id']]);

        $actual = $service->query(null)->get()->map(fn (CabRoute $r) => ['sort_order' => (int) $r->sort_order, 'id' => $r->id])->all();

        expect($actual)->toBe(array_map(fn (array $r) => ['sort_order' => (int) $r['sort_order'], 'id' => $r['id']], $expected));
    }
});
