<?php

use App\Models\Webpages\DpdpConsentLog;
use App\Models\Webpages\PageDpdp;

test('stores consent choices in a cookie and consent log', function () {
    PageDpdp::factory()->create(['id' => 1]);

    $response = $this->from('/')->post(route('dpdp-consent.store'), [
        'purposes' => [
            'necessary' => 1,
            'functional' => 0,
            'analytics' => 0,
            'marketing' => 0,
        ],
    ]);

    $response->assertRedirect('/');
    $response->assertCookie(PageDpdp::COOKIE_NAME);
    expect(DpdpConsentLog::query()->count())->toBe(1);

    $log = DpdpConsentLog::query()->first();
    expect($log?->purposes['necessary'] ?? false)->toBeTrue();
    expect($log?->purposes['analytics'] ?? true)->toBeFalse();
    expect($log?->ip_hash)->not->toBe('127.0.0.1');
});

test('rejects consent when a required purpose is turned off', function () {
    PageDpdp::factory()->create(['id' => 1]);

    $this->from('/')
        ->post(route('dpdp-consent.store'), [
            'purposes' => [
                'necessary' => 0,
                'functional' => 0,
                'analytics' => 0,
                'marketing' => 0,
            ],
        ])
        ->assertSessionHasErrors('purposes.necessary');

    expect(DpdpConsentLog::query()->count())->toBe(0);
});

test('does not collect consent when the notice is inactive', function () {
    PageDpdp::factory()->create([
        'id' => 1,
        'is_active' => false,
    ]);

    $this->from('/')
        ->post(route('dpdp-consent.store'), [
            'purposes' => [
                'necessary' => 1,
            ],
        ])
        ->assertSessionHasErrors('purposes');

    expect(DpdpConsentLog::query()->count())->toBe(0);
});
