<?php

use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingPlan;
use App\Models\Pricing\PricingSubCategory;
use Laravel\Dusk\Browser;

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

test('pricing public page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/pricing');
    });
});

test('pricing detail public page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, "/pricing/{$this->category->slug}/{$this->sub->slug}");
    });
});

test('pricing checkout public page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, "/checkout/{$this->plan->id}");
    });
});
