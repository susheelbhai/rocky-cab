<?php

use App\Models\Service\Service;

beforeEach(function () {
    $this->service = Service::unguarded(function () {
        return Service::create([
            'title' => 'Test Service',
            'slug' => 'test-service',
            'is_active' => true,
        ]);
    });
});

test('public pages are reachable', function (string $method, string $route, ?string $parameterKey) {
    $parameters = [];

    if ($parameterKey === 'service') {
        $parameters = [$this->service->slug];
    }

    $url = route($route, $parameters, false);

    $response = $this->call($method, $url);

    $response->assertOk();
})->with('servicePublicGetRoutes');

dataset('servicePublicGetRoutes', [
    ['GET', 'services', null],
    ['GET', 'serviceDetail', 'service'],
]);
