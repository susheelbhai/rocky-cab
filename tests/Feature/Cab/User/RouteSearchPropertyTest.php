<?php

use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Services\Cab\RouteSearch;

/**
 * Feature: rocky-cab-website, Property 5: Route search returns exactly the matching routes
 *
 * **Validates: Requirements 4.4**
 */
const ROUTE_SEARCH_NAME_PARTS = [
    'Patna', 'gaya', 'RANCHI', 'Bhagalpur', 'Kota', 'Delhi', 'new', 'City', 'Port', 'a', 'B',
    '100%', 'a_b', 'x\\y', '50%_off', '_', '%', '\\', 'Over%Under', 'Back\\slash', 'u_v',
];

function routeSearchRandomName(): string
{
    $parts = [];
    $count = mt_rand(1, 3);
    for ($i = 0; $i < $count; $i++) {
        $parts[] = ROUTE_SEARCH_NAME_PARTS[mt_rand(0, count(ROUTE_SEARCH_NAME_PARTS) - 1)];
    }

    return implode(mt_rand(0, 1) ? ' ' : '', $parts);
}

function routeSearchRandomCase(string $text): string
{
    $out = '';
    foreach (mb_str_split($text) as $char) {
        $out .= mt_rand(0, 1) ? mb_strtoupper($char) : mb_strtolower($char);
    }

    return $out;
}

/**
 * @param  array<int, string>  $names
 */
function routeSearchRandomTerm(array $names): string
{
    $literals = ['%', '_', '\\', '%%', '__', '\\\\', '%_', '_\\', '\\%'];
    $roll = mt_rand(0, 9);

    if ($roll < 3) {
        return $literals[mt_rand(0, count($literals) - 1)];
    }

    if ($roll === 3) {
        return 'zzqq'.mt_rand(1, 99);
    }

    $name = $names[mt_rand(0, count($names) - 1)];
    $length = mb_strlen($name);
    $start = mt_rand(0, $length - 1);
    $term = trim(mb_substr($name, $start, mt_rand(1, $length - $start)));

    if ($term === '') {
        $term = $name[0] === ' ' ? 'a' : $name[0];
    }

    return routeSearchRandomCase($term);
}

test('route search returns exactly the active routes whose city names contain the term', function () {
    mt_srand(20260521);
    $service = new RouteSearch;
    $slug = 0;

    for ($iteration = 0; $iteration < 60; $iteration++) {
        CabRoute::query()->delete();
        CabCity::query()->delete();

        $cities = [];
        $cityCount = mt_rand(2, 6);
        for ($i = 0; $i < $cityCount; $i++) {
            $cities[] = CabCity::factory()->create([
                'name' => routeSearchRandomName(),
                'slug' => 'city-'.(++$slug),
            ]);
        }

        $pairs = [];
        $routes = [];
        $routeCount = mt_rand(1, 8);
        for ($i = 0; $i < $routeCount; $i++) {
            $pickup = $cities[mt_rand(0, $cityCount - 1)];
            $drop = $cities[mt_rand(0, $cityCount - 1)];
            if (isset($pairs[$pickup->id.'-'.$drop->id])) {
                continue;
            }
            $pairs[$pickup->id.'-'.$drop->id] = true;

            $routes[] = CabRoute::factory()->create([
                'pickup_city_id' => $pickup->id,
                'drop_city_id' => $drop->id,
                'slug' => 'route-'.(++$slug),
                'is_active' => mt_rand(0, 3) > 0 ? 1 : 0,
                'sort_order' => mt_rand(0, 5),
            ]);
        }

        $names = array_map(fn (CabCity $city) => $city->name, $cities);

        for ($t = 0; $t < 6; $t++) {
            $term = routeSearchRandomTerm($names);

            $expected = collect($routes)
                ->filter(fn (CabRoute $route) => (int) $route->is_active === 1
                    && (mb_stripos($route->pickupCity->name, $term) !== false
                        || mb_stripos($route->dropCity->name, $term) !== false))
                ->pluck('id')
                ->sort()
                ->values()
                ->all();

            $actual = $service->query($term)->pluck('cab_routes.id')->sort()->values()->all();

            expect($actual)->toBe($expected, "term [{$term}] iteration {$iteration}");
        }
    }
});

test('route search with only wildcard characters matches literal occurrences only', function () {
    $plain = CabCity::factory()->create(['name' => 'Plainville', 'slug' => 'plainville']);
    $percent = CabCity::factory()->create(['name' => '100% City', 'slug' => 'percent-city']);
    $underscore = CabCity::factory()->create(['name' => 'a_b Town', 'slug' => 'underscore-town']);
    $slash = CabCity::factory()->create(['name' => 'x\\y Port', 'slug' => 'slash-port']);

    $percentRoute = CabRoute::factory()->create(['pickup_city_id' => $plain->id, 'drop_city_id' => $percent->id, 'slug' => 'r-percent']);
    $underscoreRoute = CabRoute::factory()->create(['pickup_city_id' => $underscore->id, 'drop_city_id' => $plain->id, 'slug' => 'r-underscore']);
    $slashRoute = CabRoute::factory()->create(['pickup_city_id' => $slash->id, 'drop_city_id' => $plain->id, 'slug' => 'r-slash']);

    $service = new RouteSearch;

    expect($service->query('%')->pluck('cab_routes.id')->all())->toBe([$percentRoute->id]);
    expect($service->query('_')->pluck('cab_routes.id')->all())->toBe([$underscoreRoute->id]);
    expect($service->query('\\')->pluck('cab_routes.id')->all())->toBe([$slashRoute->id]);
    expect($service->query('%%')->count())->toBe(0);
});
