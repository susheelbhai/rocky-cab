<?php

namespace App\Http\Controllers\Pricing\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pricing\PricingSubCategoryRequest;
use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingSubCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PricingSubCategoryController extends Controller
{
    public function index()
    {
        $data = PricingSubCategory::orderBy('sort_order')->latest('id')->with('category:id,title')->withCount('plans')->paginate(15)->through(fn ($sub) => [
            'id' => $sub->id,
            'title' => $sub->title,
            'slug' => $sub->slug,
            'category' => $sub->category?->title,
            'plans_count' => $sub->plans_count,
            'is_default' => $sub->is_default,
            'is_active' => $sub->is_active,
            'sort_order' => $sub->sort_order,
            'created_date' => $sub->created_date,
        ]);

        $this->seo(title: 'Pricing Sub-Categories — Admin');
        $this->breadcrumbs([['title' => 'Pricing Sub-Categories']]);

        return $this->render('pricing/admin/sub_category/index', compact('data'));
    }

    public function create()
    {
        $categories = $this->categoryOptions();

        $this->seo(title: 'Create Pricing Sub-Category — Admin');
        $this->breadcrumbs([['title' => 'Pricing Sub-Categories', 'href' => route('admin.pricing-sub-category.index')], ['title' => 'Create']]);

        return $this->render('pricing/admin/sub_category/create', compact('categories'));
    }

    public function store(PricingSubCategoryRequest $request): RedirectResponse|JsonResponse
    {
        $data = new PricingSubCategory;
        $data->pricing_category_id = $request->pricing_category_id;
        $data->title = $request->title;
        $data->slug = $this->uniqueSlug(Str::slug($request->title));
        $data->short_description = $request->short_description;
        $data->is_default = $request->is_default;
        $data->sort_order = $request->sort_order ?? 0;
        $data->is_active = $request->is_active;
        $data->save();

        $this->syncDefault($data);

        return $this->respond('admin.pricing-sub-category.index', 'Pricing sub-category created successfully');
    }

    public function show($id)
    {
        $data = PricingSubCategory::with('category:id,title')->withCount('plans')->findOrFail($id);

        $this->seo(title: "{$data->title} — Admin");
        $this->breadcrumbs([['title' => 'Pricing Sub-Categories', 'href' => route('admin.pricing-sub-category.index')], ['title' => 'Detail']]);

        return $this->render('pricing/admin/sub_category/show', compact('data'));
    }

    public function edit($id)
    {
        $data = PricingSubCategory::findOrFail($id);
        $categories = $this->categoryOptions();

        $this->seo(title: 'Edit Pricing Sub-Category — Admin');
        $this->breadcrumbs([['title' => 'Pricing Sub-Categories', 'href' => route('admin.pricing-sub-category.index')], ['title' => 'Edit']]);

        return $this->render('pricing/admin/sub_category/edit', compact('data', 'categories'));
    }

    public function update(PricingSubCategoryRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = PricingSubCategory::findOrFail($id);
        $data->pricing_category_id = $request->pricing_category_id;
        $data->title = $request->title;
        // Slug intentionally never changes after creation to preserve URLs.
        $data->short_description = $request->short_description;
        $data->is_default = $request->is_default;
        $data->sort_order = $request->sort_order ?? $data->sort_order;
        $data->is_active = $request->is_active;
        $data->update();

        $this->syncDefault($data);

        return $this->respond('admin.pricing-sub-category.index', 'Pricing sub-category updated successfully');
    }

    public function destroy(PricingSubCategory $pricingSubCategory): RedirectResponse|JsonResponse
    {
        $pricingSubCategory->delete();

        return $this->respond('admin.pricing-sub-category.index', 'Pricing sub-category deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:pricing_sub_categories,id',
        ]);

        foreach ($request->ids as $position => $id) {
            PricingSubCategory::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    /**
     * Ensure only one sub-category is the default across the whole feature.
     */
    private function syncDefault(PricingSubCategory $sub): void
    {
        if ((int) $sub->is_default === 1) {
            PricingSubCategory::where('id', '!=', $sub->id)->where('is_default', 1)->update(['is_default' => 0]);
        }
    }

    /**
     * @return array<int, array{label: string, value: int}>
     */
    private function categoryOptions(): array
    {
        return PricingCategory::orderBy('sort_order')->orderBy('title')->get(['id', 'title'])
            ->map(fn ($category) => ['label' => $category->title, 'value' => $category->id])
            ->all();
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $slug = Str::slug($slug);
        $slug = $slug !== '' ? $slug : Str::random(8);

        $exists = fn (string $candidate) => PricingSubCategory::where('slug', $candidate)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if (! $exists($slug)) {
            return $slug;
        }

        for ($i = 2; $i <= 1000; $i++) {
            $candidate = "{$slug}-{$i}";
            if (! $exists($candidate)) {
                return $candidate;
            }
        }

        return $slug.'-'.Str::random(6);
    }
}
