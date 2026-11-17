<?php

use App\Models\Auth\Admin;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

function adminWebpagesGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer '.test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertAdminWebpagesJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('admin faq returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/faq');
    assertAdminWebpagesJson($response, '/api/v1/admin/faq');
});

test('admin team returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/team');
    assertAdminWebpagesJson($response, '/api/v1/admin/team');
});

test('admin testimonial returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/testimonial');
    assertAdminWebpagesJson($response, '/api/v1/admin/testimonial');
});

test('admin portfolio returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/portfolio');
    assertAdminWebpagesJson($response, '/api/v1/admin/portfolio');
});

test('admin gallery returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/gallery');
    assertAdminWebpagesJson($response, '/api/v1/admin/gallery');
});

test('admin newsletter returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/newsletter');
    assertAdminWebpagesJson($response, '/api/v1/admin/newsletter');
});

test('admin important links returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/important_links');
    assertAdminWebpagesJson($response, '/api/v1/admin/important_links');
});

test('admin user query returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/userQuery');
    assertAdminWebpagesJson($response, '/api/v1/admin/userQuery');
});

test('admin dpdp consent returns valid JSON', function () {
    $response = adminWebpagesGet('/api/v1/admin/pages/dpdpPage');
    assertAdminWebpagesJson($response, '/api/v1/admin/pages/dpdpPage');
});
