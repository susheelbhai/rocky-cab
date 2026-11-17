<?php

use App\Models\Auth\Admin;
use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingPlan;
use App\Models\Pricing\PricingSubCategory;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->admin = Admin::unguarded(function () {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin.pricing@example.com',
            'password' => 'password',
        ]);
    });
});

test('admin can view pricing category pages', function () {
    $category = PricingCategory::factory()->create();

    $this->actingAs($this->admin, 'admin')->get(route('admin.pricing-category.index'))->assertOk();
    $this->actingAs($this->admin, 'admin')->get(route('admin.pricing-category.create'))->assertOk();
    $this->actingAs($this->admin, 'admin')->get(route('admin.pricing-category.show', $category->id))->assertOk();
    $this->actingAs($this->admin, 'admin')->get(route('admin.pricing-category.edit', $category->id))->assertOk();
});

test('admin can create a pricing category', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.pricing-category.store'), ['title' => 'Web Dev', 'is_active' => 1])
        ->assertRedirect(route('admin.pricing-category.index'));

    $this->assertDatabaseHas('pricing_categories', ['title' => 'Web Dev', 'slug' => Str::slug('Web Dev')]);
});

test('admin can create a pricing sub-category', function () {
    $category = PricingCategory::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.pricing-sub-category.store'), [
            'pricing_category_id' => $category->id,
            'title' => 'Informatic Website',
            'is_default' => 1,
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.pricing-sub-category.index'));

    $this->assertDatabaseHas('pricing_sub_categories', ['title' => 'Informatic Website', 'is_default' => 1]);
});

test('setting a sub-category default clears other defaults', function () {
    $category = PricingCategory::factory()->create();
    $first = PricingSubCategory::factory()->create(['pricing_category_id' => $category->id, 'is_default' => 1]);

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.pricing-sub-category.store'), [
            'pricing_category_id' => $category->id,
            'title' => 'New Default',
            'is_default' => 1,
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.pricing-sub-category.index'));

    expect($first->fresh()->is_default)->toBe(0);
    expect(PricingSubCategory::where('is_default', 1)->count())->toBe(1);
});

test('admin can create a pricing plan with features stored as json', function () {
    $sub = PricingSubCategory::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.pricing-plan.store'), [
            'pricing_sub_category_id' => $sub->id,
            'title' => 'Static',
            'price' => 7999,
            'features' => ['5 Pages', 'Responsive Design', 'Contact Form'],
            'is_popular' => 0,
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.pricing-plan.index'));

    $plan = PricingPlan::where('title', 'Static')->first();
    expect($plan)->not->toBeNull();
    expect($plan->features)->toBe(['5 Pages', 'Responsive Design', 'Contact Form']);
});

test('features submitted as a comma-separated string are normalized to an array', function () {
    $sub = PricingSubCategory::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.pricing-plan.store'), [
            'pricing_sub_category_id' => $sub->id,
            'title' => 'Blade Plan',
            'price' => 4999,
            'features' => '5 Pages, Responsive Design ,Contact Form',
            'is_popular' => 0,
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.pricing-plan.index'));

    $plan = PricingPlan::where('title', 'Blade Plan')->first();
    expect($plan->features)->toBe(['5 Pages', 'Responsive Design', 'Contact Form']);
});

test('admin can update a pricing plan', function () {
    $plan = PricingPlan::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->patch(route('admin.pricing-plan.update', $plan->id), [
            'pricing_sub_category_id' => $plan->pricing_sub_category_id,
            'title' => 'Updated Plan',
            'price' => 9999,
            'is_popular' => 1,
            'is_active' => 1,
        ])
        ->assertRedirect(route('admin.pricing-plan.index'));

    expect($plan->fresh()->title)->toBe('Updated Plan');
});
