<?php

namespace App\Http\Controllers\Pricing\User;

use App\Http\Controllers\Controller;
use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingSubCategory;
use Illuminate\Contracts\Database\Eloquent\Builder;

class PricingController extends Controller
{
    /**
     * Landing: auto-select the default sub-category (and its category).
     * Only sub-categories that actually have active plans are considered.
     */
    public function index()
    {
        $default = PricingSubCategory::whereIsActive(1)->where('is_default', 1)
            ->whereHas('category', fn ($q) => $q->whereIsActive(1))
            ->whereHas('plans', $this->activePlan())
            ->first();

        if (! $default) {
            $default = PricingSubCategory::whereIsActive(1)
                ->whereHas('category', fn ($q) => $q->whereIsActive(1))
                ->whereHas('plans', $this->activePlan())
                ->orderBy('sort_order')->orderBy('id')->first();
        }

        $categorySlug = $default?->category?->slug;
        $subSlug = $default?->slug;

        return $this->renderPricing($categorySlug, $subSlug, route('pricing'));
    }

    /**
     * A category is selected — show its first sub-category that has active plans.
     */
    public function category(string $categorySlug)
    {
        $category = PricingCategory::whereSlug($categorySlug)->whereIsActive(1)->firstOrFail();

        $sub = $category->subCategories()->whereIsActive(1)
            ->whereHas('plans', $this->activePlan())
            ->first();

        return $this->renderPricing($categorySlug, $sub?->slug, route('pricing.category', $categorySlug));
    }

    /**
     * A specific sub-category is selected.
     */
    public function show(string $categorySlug, string $subSlug)
    {
        $category = PricingCategory::whereSlug($categorySlug)->whereIsActive(1)->firstOrFail();
        $sub = PricingSubCategory::whereSlug($subSlug)->where('pricing_category_id', $category->id)->whereIsActive(1)->firstOrFail();

        return $this->renderPricing($category->slug, $sub->slug, route('pricing.detail', [$category->slug, $sub->slug]));
    }

    /**
     * Shared render: builds categories (tabs), the active category's sub-categories
     * (sidebar), and the active sub-category's plans (cards).
     *
     * Categories with no active-plan sub-category, and sub-categories with no active
     * plans, are hidden from the public navigation.
     */
    private function renderPricing(?string $categorySlug, ?string $subSlug, string $canonical)
    {
        $categories = PricingCategory::whereIsActive(1)
            ->whereHas('subCategories', fn ($q) => $q->whereIsActive(1)->whereHas('plans', $this->activePlan()))
            ->orderBy('sort_order')->orderBy('id')
            ->get(['id', 'title', 'slug'])
            ->map(fn ($c) => [
                'id' => $c->id,
                'title' => $c->title,
                'slug' => $c->slug,
                'url' => route('pricing.category', $c->slug),
            ])->all();

        $activeCategory = null;
        if ($categorySlug) {
            $activeCategory = PricingCategory::whereSlug($categorySlug)->whereIsActive(1)->first();
        }
        $activeCategory ??= PricingCategory::whereIsActive(1)
            ->whereHas('subCategories', fn ($q) => $q->whereIsActive(1)->whereHas('plans', $this->activePlan()))
            ->orderBy('sort_order')->orderBy('id')->first();

        $subCategories = [];
        $activeSub = null;

        if ($activeCategory) {
            $subCollection = $activeCategory->subCategories()->whereIsActive(1)
                ->whereHas('plans', $this->activePlan())
                ->get();

            if ($subSlug) {
                $activeSub = $subCollection->firstWhere('slug', $subSlug);
            }
            $activeSub ??= $subCollection->first();

            $subCategories = $subCollection->map(fn ($s) => [
                'id' => $s->id,
                'title' => $s->title,
                'slug' => $s->slug,
                'short_description' => $s->short_description,
                'url' => route('pricing.detail', [$activeCategory->slug, $s->slug]),
                'is_active' => $activeSub && $activeSub->id === $s->id,
            ])->all();
        }

        $plans = [];
        if ($activeSub) {
            $activeSub->load(['plans' => fn ($q) => $q->where('is_active', 1)]);
            $plans = $activeSub->plans->values()->map(fn ($plan) => [
                'id' => $plan->id,
                'title' => $plan->title,
                'description' => $plan->description,
                'old_price' => $plan->old_price,
                'price' => $plan->price,
                'price_suffix' => $plan->price_suffix,
                'is_popular' => $plan->is_popular,
                'button_text' => $plan->button_text ?: 'Get Started',
                'checkout_url' => route('pricing.checkout', $plan->id),
                'features' => $plan->features ?? [],
            ])->all();
        }

        $pricingSections = config('versionSwitcher.pricing', []);

        $this->seo(
            title: 'Pricing',
            description: 'Simple, honest pricing. Choose the plan that fits your needs.',
            canonical: $canonical,
        );
        $this->breadcrumbs([['title' => 'Pricing']]);

        $active = [
            'category_slug' => $activeCategory?->slug,
            'sub_slug' => $activeSub?->slug,
            'sub_title' => $activeSub?->title,
        ];

        return $this->render('pricing/user/index', compact('categories', 'subCategories', 'plans', 'active', 'pricingSections'));
    }

    /**
     * Constraint: the sub-category has at least one active plan.
     *
     * @return \Closure(Builder): Builder
     */
    private function activePlan(): \Closure
    {
        return fn (Builder $q) => $q->where('is_active', 1);
    }
}
