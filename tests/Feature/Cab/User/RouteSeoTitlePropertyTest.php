<?php

use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;

/**
 * Feature: rocky-cab-website, Property 15: Route SEO title format
 *
 * **Validates: Requirements 16.5**
 */
test('route seo_title equals "{pickup} to {drop} Cab Service | {app name}" for any city names', function () {
    config(['app.name' => 'Rocky Cab']);
    mt_srand(15015);

    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ -.\'';
    $randomName = function () use ($alphabet): string {
        $length = mt_rand(1, 30);
        $name = '';
        for ($i = 0; $i < $length; $i++) {
            $name .= $alphabet[mt_rand(0, strlen($alphabet) - 1)];
        }

        return $name;
    };

    for ($i = 0; $i < 200; $i++) {
        $pickup = $randomName();
        $drop = $randomName();

        $route = new CabRoute;
        $route->setRelation('pickupCity', new CabCity(['name' => $pickup]));
        $route->setRelation('dropCity', new CabCity(['name' => $drop]));

        expect($route->seo_title)->toBe("{$pickup} to {$drop} Cab Service | ".config('app.name'));
    }
});
