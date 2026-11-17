<?php

use App\Models\Auth\Admin;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

function adminPricingGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer '.test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertAdminPricingJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('admin pricing category index returns valid JSON', function () {
    assertAdminPricingJson(adminPricingGet('/api/v1/admin/pricing-category'), '/api/v1/admin/pricing-category');
});

test('admin pricing sub-category index returns valid JSON', function () {
    assertAdminPricingJson(adminPricingGet('/api/v1/admin/pricing-sub-category'), '/api/v1/admin/pricing-sub-category');
});

test('admin pricing plan index returns valid JSON', function () {
    assertAdminPricingJson(adminPricingGet('/api/v1/admin/pricing-plan'), '/api/v1/admin/pricing-plan');
});

test('admin pricing order index returns valid JSON', function () {
    assertAdminPricingJson(adminPricingGet('/api/v1/admin/pricing-order'), '/api/v1/admin/pricing-order');
});
