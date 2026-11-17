<?php

function adminAuthPost(string $uri, array $data = []): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Accept' => 'application/json',
    ])->postJson($uri, $data);
}

function assertAdminAuthJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('admin login endpoint returns valid JSON', function () {
    $response = adminAuthPost('/api/v1/admin/login', []);
    assertAdminAuthJson($response, '/api/v1/admin/login');
});
