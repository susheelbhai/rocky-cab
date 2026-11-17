<?php

use App\Models\Auth\Admin;
use Illuminate\Testing\TestResponse;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

function adminBasekitCommonGet(string $uri): TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer '.test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertAdminBasekitCommonJson(TestResponse $response, string $uri): void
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

test('admin role returns valid JSON', function () {
    $response = adminBasekitCommonGet('/api/v1/admin/role');
    assertAdminBasekitCommonJson($response, '/api/v1/admin/role');
});

test('admin permission returns valid JSON', function () {
    $response = adminBasekitCommonGet('/api/v1/admin/permission');
    assertAdminBasekitCommonJson($response, '/api/v1/admin/permission');
});

test('admin notifications returns valid JSON', function () {
    $response = adminBasekitCommonGet('/api/v1/admin/notifications');
    assertAdminBasekitCommonJson($response, '/api/v1/admin/notifications');
});

test('admin unread notifications returns valid JSON', function () {
    $response = adminBasekitCommonGet('/api/v1/admin/notifications/unread');
    assertAdminBasekitCommonJson($response, '/api/v1/admin/notifications/unread');
});

test('admin unread notification count returns valid JSON', function () {
    $response = adminBasekitCommonGet('/api/v1/admin/notifications/unread-count');
    assertAdminBasekitCommonJson($response, '/api/v1/admin/notifications/unread-count');
});
