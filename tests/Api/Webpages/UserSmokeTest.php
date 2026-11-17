<?php

use App\Models\Auth\User;
use App\Models\Webpages\PageDpdp;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->token = $this->user->createToken('user-token', ['role:user'])->plainTextToken;
});

function userWebpagesGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer '.test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertUserWebpagesJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('user home returns valid JSON', function () {
    $response = userWebpagesGet('/api/v1/user');
    assertUserWebpagesJson($response, '/api/v1/user');
});

test('user about returns valid JSON', function () {
    $response = userWebpagesGet('/api/v1/user/about');
    assertUserWebpagesJson($response, '/api/v1/user/about');
});

test('user contact returns valid JSON', function () {
    $response = userWebpagesGet('/api/v1/user/contact');
    assertUserWebpagesJson($response, '/api/v1/user/contact');
});

test('user faq returns valid JSON', function () {
    $response = userWebpagesGet('/api/v1/user/faq');
    assertUserWebpagesJson($response, '/api/v1/user/faq');
});

test('user privacy returns valid JSON', function () {
    $response = userWebpagesGet('/api/v1/user/privacy');
    assertUserWebpagesJson($response, '/api/v1/user/privacy');
});

test('user tnc returns valid JSON', function () {
    $response = userWebpagesGet('/api/v1/user/tnc');
    assertUserWebpagesJson($response, '/api/v1/user/tnc');
});

test('user dpdp consent store returns valid JSON', function () {
    PageDpdp::factory()->create(['id' => 1]);

    $response = test()->withHeaders([
        'Authorization' => 'Bearer '.test()->token,
        'Accept' => 'application/json',
    ])->postJson('/api/v1/user/dpdp-consent', [
        'purposes' => [
            'necessary' => 1,
            'functional' => 1,
            'analytics' => 0,
            'marketing' => 0,
        ],
    ]);

    assertUserWebpagesJson($response, '/api/v1/user/dpdp-consent');
});
