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

test('pricing landing page is reachable', function () {
    $this->get(route('pricing', [], false))->assertOk();
});

test('pricing category page is reachable', function () {
    $this->get(route('pricing.category', $this->category->slug, false))->assertOk();
});

test('pricing detail page resolves category and sub slugs', function () {
    $this->get(route('pricing.detail', [$this->category->slug, $this->sub->slug], false))->assertOk();
});

test('pricing detail 404s for a sub not under the category', function () {
    $otherCategory = PricingCategory::factory()->create(['is_active' => 1]);

    $this->get(route('pricing.detail', [$otherCategory->slug, $this->sub->slug], false))->assertNotFound();
});

test('checkout page for a plan is reachable', function () {
    $this->get(route('pricing.checkout', $this->plan->id, false))->assertOk();
});

test('checkout stores an order and redirects', function () {
    $response = $this->post(route('pricing.checkout.store', $this->plan->id, false), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '9876543210',
    ]);

    $response->assertRedirect(route('pricing', [], false));

    $this->assertDatabaseHas('pricing_orders', [
        'pricing_plan_id' => $this->plan->id,
        'email' => 'john@example.com',
        'status' => 'pending',
    ]);
});

test('checkout validates required billing fields', function () {
    $this->post(route('pricing.checkout.store', $this->plan->id, false), [])
        ->assertSessionHasErrors(['name', 'email', 'phone']);
});
