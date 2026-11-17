<?php

use App\Models\Auth\Admin;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

function adminBasekitDashboardGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer ' . test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertAdminBasekitDashboardJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('admin setting general returns valid JSON', function () {
    $response = adminBasekitDashboardGet('/api/v1/admin/setting/general');
    assertAdminBasekitDashboardJson($response, '/api/v1/admin/setting/general');
});

test('admin pages homePage returns valid JSON', function () {
    $response = adminBasekitDashboardGet('/api/v1/admin/pages/homePage');
    assertAdminBasekitDashboardJson($response, '/api/v1/admin/pages/homePage');
});

test('admin pages aboutPage returns valid JSON', function () {
    $response = adminBasekitDashboardGet('/api/v1/admin/pages/aboutPage');
    assertAdminBasekitDashboardJson($response, '/api/v1/admin/pages/aboutPage');
});
