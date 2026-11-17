<?php

use App\Models\Service\Service;

it('includes service entries in sitemap', function () {
    $service = Service::unguarded(fn () => Service::create([
        'title' => 'Consulting',
        'slug' => 'consulting',
        'is_active' => true,
    ]));

    $response = $this->get('/sitemap.xml');

    $response->assertSuccessful();
    expect($response->getContent())
        ->toContain(route('serviceDetail', $service->slug));
});
