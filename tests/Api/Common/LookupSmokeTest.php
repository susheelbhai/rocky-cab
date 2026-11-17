<?php

use App\Models\Common\State;
use App\Models\Dashboard\Setting;
use App\Models\Webpages\PageAuth;
use Illuminate\Testing\TestResponse;

function lookupGet(string $uri): TestResponse
{
    return test()->withHeaders([
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertLookupJson(TestResponse $response, string $uri): void
{
    $content = $response->getContent();
    expect($content)->not->toContain('<!DOCTYPE html', "Endpoint {$uri} returned HTML");
    expect($content)->not->toContain('<html', "Endpoint {$uri} returned HTML");
    $json = json_decode($content, true);
    expect($json)->not->toBeNull("Endpoint {$uri} returned invalid JSON");
    expect($content)->not->toContain('"trace":', "Endpoint {$uri} exposed stack trace");
    expect($content)->not->toContain('/Users/', "Endpoint {$uri} exposed file paths");
    expect($content)->not->toContain('"exception":', "Endpoint {$uri} exposed exception class");
}

test('lookup app-config returns native-relevant app.php keys only', function () {
    config([
        'app.name' => 'Native Config App',
        'app.url' => 'https://native.example.test',
        'app.timezone' => 'Asia/Kolkata',
        'app.locale' => 'en',
        'app.fallback_locale' => 'en',
        'app.appearance_default' => 'light',
        'app.filter_async_threshold' => 50,
        'app.watermark' => 1,
        'app.google_analytics_id' => 'G-TEST',
        'app.facebook_pixel_id' => '123456',
        'app.key' => 'base64:should-never-leak',
        'app.seeder_env' => 'testing',
        'app.env' => 'local',
    ]);

    $uri = '/api/v1/lookup/app-config';
    $response = lookupGet($uri);

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('success', true);
    $response->assertJsonPath('data.app.name', 'Native Config App');
    $response->assertJsonPath('data.app.url', 'https://native.example.test');
    $response->assertJsonPath('data.app.filter_async_threshold', 50);
    $response->assertJsonPath('data.app.google_analytics_id', 'G-TEST');
    $response->assertJsonMissingPath('data.app.key');
    $response->assertJsonMissingPath('data.app.seeder_env');
    $response->assertJsonMissingPath('data.app.env');
    $response->assertJsonMissingPath('data.app.debug');
    $response->assertJsonStructure([
        'data' => [
            'app' => [
                'name',
                'url',
                'timezone',
                'locale',
                'fallback_locale',
                'appearance_default',
                'filter_async_threshold',
                'watermark',
                'google_analytics_id',
                'facebook_pixel_id',
            ],
        ],
    ]);
});

test('lookup states returns valid JSON with raw state data', function () {
    $state = State::factory()->create([
        'name' => 'Karnataka',
        'gst_state_code' => '29',
        'gst_state_short_name' => 'KA',
    ]);

    $uri = '/api/v1/lookup/states';
    $response = lookupGet($uri);

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('success', true);
    $response->assertJsonPath('data.states.0.id', $state->id);
    $response->assertJsonPath('data.states.0.name', 'Karnataka');
    $response->assertJsonPath('data.states.0.gst_state_code', '29');
    $response->assertJsonPath('data.states.0.gst_state_short_name', 'KA');
});

test('lookup states source returns sync options when under threshold', function () {
    config(['app.filter_async_threshold' => 50]);

    $state = State::factory()->create([
        'name' => 'Sync Source State',
        'gst_state_code' => '27',
        'gst_state_short_name' => 'MH',
    ]);

    $uri = '/api/v1/lookup/states/selectSource';
    $response = lookupGet($uri);

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('success', true);
    $response->assertJsonPath('data.source.value', '');
    $response->assertJsonPath('data.source.selectedOption', null);
    $response->assertJsonMissingPath('data.source.searchUrl');
    $response->assertJsonFragment([
        'value' => (string) $state->id,
        'label' => 'Sync Source State',
    ]);
});

test('lookup states source returns searchUrl when over threshold', function () {
    config(['app.filter_async_threshold' => 2]);

    State::factory()->count(3)->create();

    $uri = '/api/v1/lookup/states/selectSource';
    $response = lookupGet($uri.'?with_gst_code=1');

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('success', true);
    $response->assertJsonMissingPath('data.source.options');
    $response->assertJsonPath(
        'data.source.searchUrl',
        route('api.lookup.states.search', ['with_gst_code' => 1]),
    );
});

test('lookup states source resolves selectedOption from value', function () {
    config(['app.filter_async_threshold' => 50]);

    $state = State::factory()->create([
        'name' => 'Selected Source State',
        'gst_state_code' => '10',
        'gst_state_short_name' => 'BR',
    ]);

    $uri = '/api/v1/lookup/states/selectSource?value='.$state->id;
    $response = lookupGet($uri);

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('data.source.value', (string) $state->id);
    $response->assertJsonPath('data.source.selectedOption.value', (string) $state->id);
    $response->assertJsonPath('data.source.selectedOption.label', 'Selected Source State');
});

test('lookup states search returns async-select results', function () {
    $match = State::factory()->create([
        'name' => 'Kerala Unique Search',
        'gst_state_code' => '32',
        'gst_state_short_name' => 'KL',
    ]);
    State::factory()->create([
        'name' => 'Other State',
        'gst_state_code' => '99',
        'gst_state_short_name' => 'OT',
    ]);

    $this->getJson(route('api.lookup.states.search', ['q' => 'Kerala Unique']))
        ->assertOk()
        ->assertJsonPath('results.0.id', $match->id)
        ->assertJsonPath('results.0.label', 'Kerala Unique Search');

    $this->getJson(route('api.lookup.states.search', [
        'q' => 'Kerala Unique',
        'with_gst_code' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('results.0.label', 'Kerala Unique Search (32)');

    $this->getJson(route('api.lookup.states.search', ['q' => '']))
        ->assertOk()
        ->assertJsonPath('results', []);
});

test('lookup branding returns valid JSON with website settings only', function () {
    config(['features.dashboard' => true]);

    Setting::query()->updateOrCreate(
        ['id' => 1],
        ['app_name' => 'Native Test App', 'email' => 'hello@example.com'],
    );

    $uri = '/api/v1/lookup/branding';
    $response = lookupGet($uri);

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('success', true);
    $response->assertJsonPath('data.settings.app_name', 'Native Test App');
    $response->assertJsonPath('data.settings.email', 'hello@example.com');
    $response->assertJsonMissingPath('data.auth');
    $response->assertJsonStructure([
        'data' => [
            'settings' => [
                'app_name',
                'favicon',
                'dark_logo',
                'light_logo',
                'square_dark_logo',
                'square_light_logo',
            ],
        ],
    ]);
});

test('lookup auth returns valid JSON with auth page image urls', function () {
    PageAuth::query()->firstOrCreate(['id' => 1]);

    $uri = '/api/v1/lookup/auth';
    $response = lookupGet($uri);

    $response->assertOk();
    assertLookupJson($response, $uri);

    $response->assertJsonPath('success', true);
    $response->assertJsonMissingPath('data.settings');
    $response->assertJsonStructure([
        'data' => [
            'side_image',
        ],
    ]);
});
