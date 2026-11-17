<?php

use App\Models\Auth\Admin;
use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingOrder;
use App\Models\Pricing\PricingPlan;
use App\Models\Pricing\PricingSubCategory;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin pricing category pages have no JS errors', function () {
    $category = PricingCategory::factory()->create();
    $this->browse(function (Browser $browser) use ($category) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-category');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-category/create');
        visitAndAssertNoJsErrors($browser, "/admin/pricing-category/{$category->id}");
        visitAndAssertNoJsErrors($browser, "/admin/pricing-category/{$category->id}/edit");
    });
});

test('admin pricing sub-category pages have no JS errors', function () {
    $sub = PricingSubCategory::factory()->create();
    $this->browse(function (Browser $browser) use ($sub) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-sub-category');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-sub-category/create');
        visitAndAssertNoJsErrors($browser, "/admin/pricing-sub-category/{$sub->id}");
        visitAndAssertNoJsErrors($browser, "/admin/pricing-sub-category/{$sub->id}/edit");
    });
});

test('admin pricing plan pages have no JS errors', function () {
    $plan = PricingPlan::factory()->create();
    $this->browse(function (Browser $browser) use ($plan) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-plan');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-plan/create');
        visitAndAssertNoJsErrors($browser, "/admin/pricing-plan/{$plan->id}");
        visitAndAssertNoJsErrors($browser, "/admin/pricing-plan/{$plan->id}/edit");
    });
});

test('admin pricing order pages have no JS errors', function () {
    $order = PricingOrder::factory()->create();
    $this->browse(function (Browser $browser) use ($order) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pricing-order');
        visitAndAssertNoJsErrors($browser, "/admin/pricing-order/{$order->id}");
    });
});
