<?php

namespace App\Http\Controllers\Pricing\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pricing\PricingPlanRequest;
use App\Models\Pricing\PricingPlan;
use App\Models\Pricing\PricingSubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PricingPlanController extends Controller
{
    public function index()
    {
        $data = PricingPlan::orderBy('sort_order')->latest('id')->with('subCategory:id,title')->paginate(15)->through(fn ($plan) => [
            'id' => $plan->id,
            'title' => $plan->title,
            'sub_category' => $plan->subCategory?->title,
            'price' => $plan->price,
            'old_price' => $plan->old_price,
            'price_suffix' => $plan->price_suffix,
            'is_popular' => $plan->is_popular,
            'features_count' => count($plan->features ?? []),
            'is_active' => $plan->is_active,
            'sort_order' => $plan->sort_order,
            'created_date' => $plan->created_date,
        ]);

        $this->seo(title: 'Pricing Plans — Admin');
        $this->breadcrumbs([['title' => 'Pricing Plans']]);

        return $this->render('pricing/admin/plan/index', compact('data'));
    }

    public function create()
    {
        $subCategories = $this->subCategoryOptions();

        $this->seo(title: 'Create Pricing Plan — Admin');
        $this->breadcrumbs([['title' => 'Pricing Plans', 'href' => route('admin.pricing-plan.index')], ['title' => 'Create']]);

        return $this->render('pricing/admin/plan/create', compact('subCategories'));
    }

    public function store(PricingPlanRequest $request): RedirectResponse|JsonResponse
    {
        $data = new PricingPlan;
        $this->fill($data, $request);
        $data->save();

        return $this->respond('admin.pricing-plan.index', 'Pricing plan created successfully');
    }

    public function show($id)
    {
        $data = PricingPlan::with('subCategory.category')->findOrFail($id);

        $this->seo(title: "{$data->title} — Admin");
        $this->breadcrumbs([['title' => 'Pricing Plans', 'href' => route('admin.pricing-plan.index')], ['title' => 'Detail']]);

        return $this->render('pricing/admin/plan/show', compact('data'));
    }

    public function edit($id)
    {
        $data = PricingPlan::findOrFail($id);
        $subCategories = $this->subCategoryOptions();

        $this->seo(title: 'Edit Pricing Plan — Admin');
        $this->breadcrumbs([['title' => 'Pricing Plans', 'href' => route('admin.pricing-plan.index')], ['title' => 'Edit']]);

        return $this->render('pricing/admin/plan/edit', compact('data', 'subCategories'));
    }

    public function update(PricingPlanRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = PricingPlan::findOrFail($id);
        $this->fill($data, $request);
        $data->update();

        return $this->respond('admin.pricing-plan.index', 'Pricing plan updated successfully');
    }

    public function destroy(PricingPlan $pricingPlan): RedirectResponse|JsonResponse
    {
        $pricingPlan->delete();

        return $this->respond('admin.pricing-plan.index', 'Pricing plan deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:pricing_plans,id',
        ]);

        foreach ($request->ids as $position => $id) {
            PricingPlan::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    private function fill(PricingPlan $data, PricingPlanRequest $request): void
    {
        $data->pricing_sub_category_id = $request->pricing_sub_category_id;
        $data->title = $request->title;
        $data->description = $request->description;
        $data->old_price = $request->old_price;
        $data->price = $request->price;
        $data->price_suffix = $request->price_suffix;
        $data->features = $request->features ?? [];
        $data->is_popular = $request->is_popular;
        $data->button_text = $request->button_text ?: 'Get Started';
        $data->sort_order = $request->sort_order ?? ($data->sort_order ?? 0);
        $data->is_active = $request->is_active;
    }

    /**
     * @return array<int, array{label: string, value: int}>
     */
    private function subCategoryOptions(): array
    {
        return PricingSubCategory::with('category:id,title')->orderBy('sort_order')->orderBy('title')->get(['id', 'title', 'pricing_category_id'])
            ->map(fn ($sub) => [
                'label' => ($sub->category?->title ? $sub->category->title.' › ' : '').$sub->title,
                'value' => $sub->id,
            ])
            ->all();
    }
}
