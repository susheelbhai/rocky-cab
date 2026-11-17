<?php

use App\Models\Service\Service;

test('services index page renders successfully', function () {
    $this->get(route('services'))
        ->assertOk();
});

test('service detail page renders successfully', function () {
    $service = Service::unguarded(fn () => Service::create([
        'title' => 'Test Service',
        'slug' => 'test-service',
        'short_description' => 'Service description',
        'is_active' => 1,
    ]));

    $this->get(route('serviceDetail', $service->slug))
        ->assertOk();
});
