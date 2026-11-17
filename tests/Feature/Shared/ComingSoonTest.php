<?php

use App\Support\ComingSoon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

function reloadApplicationWithLiveAt(?string $liveAt): void
{
    $value = $liveAt ?? '';

    putenv('LIVE_AT='.$value);
    $_ENV['LIVE_AT'] = $value;
    $_SERVER['LIVE_AT'] = $value;
    Env::getRepository()->set('LIVE_AT', $value);

    test()->refreshApplication();
    test()->artisan('migrate', ['--force' => true]);
    test()->withoutVite();
}

beforeEach(function () {
    $this->withoutVite();
});

afterEach(function () {
    Carbon::setTestNow();
    putenv('LIVE_AT=');
    $_ENV['LIVE_AT'] = '';
    $_SERVER['LIVE_AT'] = '';
    Env::getRepository()->set('LIVE_AT', '');
});

test('coming soon route is not registered when live_at is empty', function () {
    reloadApplicationWithLiveAt('');

    expect(ComingSoon::isActive())->toBeFalse()
        ->and(Route::has('coming-soon'))->toBeFalse();

    $this->get('/')->assertSuccessful();
});

test('coming soon intercepts any url while live_at is in the future', function () {
    reloadApplicationWithLiveAt(now()->addDay()->toDateTimeString());

    expect(ComingSoon::isActive())->toBeTrue()
        ->and(Route::has('coming-soon'))->toBeTrue();

    $this->get('/')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page
            ->component('common/user/coming-soon/index')
            ->has('appName')
            ->has('heading')
            ->has('badge')
            ->has('subtitle')
            ->has('copyright')
            ->has('logoMark')
            ->has('logoUrl')
            ->where('liveAt', ComingSoon::formattedLiveAt())
            ->where('liveAtIso', ComingSoon::isoLiveAt())
        );

    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertInertia(fn (Assert $page) => $page->component('common/user/coming-soon/index'));
});

test('regular routes load again after live_at', function () {
    $goesLiveAt = now()->copy()->addHour();
    reloadApplicationWithLiveAt($goesLiveAt->toDateTimeString());

    $this->get('/')->assertInertia(fn (Assert $page) => $page->component('common/user/coming-soon/index'));

    Carbon::setTestNow($goesLiveAt->copy()->addSecond());
    reloadApplicationWithLiveAt($goesLiveAt->toDateTimeString());
    Carbon::setTestNow($goesLiveAt->copy()->addSecond());

    expect(ComingSoon::isActive())->toBeFalse()
        ->and(Route::has('coming-soon'))->toBeFalse();

    $this->get('/')->assertSuccessful();
});

test('health check stays available while coming soon is active', function () {
    reloadApplicationWithLiveAt(now()->addDay()->toDateTimeString());

    $this->get('/up')->assertSuccessful();
});

test('api urls return coming soon json while live_at is in the future', function () {
    reloadApplicationWithLiveAt(now()->addDay()->toDateTimeString());

    $this->getJson('/api/v1/anything')
        ->assertStatus(503)
        ->assertJson([
            'success' => false,
            'message' => 'Coming soon',
            'status_code' => 503,
        ]);
});

test('newsletter post is not swallowed by coming soon catch-all', function () {
    reloadApplicationWithLiveAt(now()->addDay()->toDateTimeString());

    $response = $this->from('/')->post('/newsletter', [
        'email' => 'notify@example.com',
    ]);

    if (Route::has('newsletter')) {
        $response->assertRedirect()->assertSessionHasNoErrors();
    } else {
        $response->assertNotFound();
    }
});
