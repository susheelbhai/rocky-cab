<?php

use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingPlan;
use App\Models\Pricing\PricingSubCategory;

beforeEach(function () {
    $this->category = PricingCategory::factory()->create(['is_active' => 1]);
    $this->sub = PricingSubCategory::factory()->create([
        'pricing_category_id' => $this->category->id,
        'is_default' => 1,
        'is_active' => 1,
    ]);
    $this->plan = PricingPlan::factory()->create([
        'pricing_sub_category_id' => $this->sub->id,
        'is_active' => 1,
    ]);
});

function userPricingGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders(['Accept' => 'application/json'])->getJson($uri);
}

function assertUserPricingJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('user pricing landing returns valid JSON', function () {
    assertUserPricingJson(userPricingGet('/api/v1/user/pricing'), '/api/v1/user/pricing');
});

test('user pricing detail returns valid JSON', function () {
    $uri = "/api/v1/user/pricing/{$this->category->slug}/{$this->sub->slug}";
    assertUserPricingJson(userPricingGet($uri), $uri);
});

test('user pricing checkout returns valid JSON', function () {
    $uri = "/api/v1/user/checkout/{$this->plan->id}";
    assertUserPricingJson(userPricingGet($uri), $uri);
});
