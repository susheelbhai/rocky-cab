<?php

namespace App\Http\Controllers\Pricing\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pricing\PricingCategoryRequest;
use App\Models\Pricing\PricingCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PricingCategoryController extends Controller
{
    public function index()
    {
        $data = PricingCategory::orderBy('sort_order')->latest('id')->withCount('subCategories')->paginate(15)->through(fn ($category) => [
            'id' => $category->id,
            'title' => $category->title,
            'slug' => $category->slug,
            'sub_categories_count' => $category->sub_categories_count,
            'is_active' => $category->is_active,
            'sort_order' => $category->sort_order,
            'created_date' => $category->created_date,
        ]);

        $this->seo(title: 'Pricing Categories — Admin');
        $this->breadcrumbs([['title' => 'Pricing Categories']]);

        return $this->render('pricing/admin/category/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Pricing Category — Admin');
        $this->breadcrumbs([['title' => 'Pricing Categories', 'href' => route('admin.pricing-category.index')], ['title' => 'Create']]);

        return $this->render('pricing/admin/category/create');
    }

    public function store(PricingCategoryRequest $request): RedirectResponse|JsonResponse
    {
        $data = new PricingCategory;
        $data->title = $request->title;
        $data->slug = $this->uniqueSlug(Str::slug($request->title));
        $data->sort_order = $request->sort_order ?? 0;
        $data->is_active = $request->is_active;
        $data->save();

        return $this->respond('admin.pricing-category.index', 'Pricing category created successfully');
    }

    public function show($id)
    {
        $data = PricingCategory::withCount('subCategories')->findOrFail($id);

        $this->seo(title: "{$data->title} — Admin");
        $this->breadcrumbs([['title' => 'Pricing Categories', 'href' => route('admin.pricing-category.index')], ['title' => 'Detail']]);

        return $this->render('pricing/admin/category/show', compact('data'));
    }

    public function edit($id)
    {
        $data = PricingCategory::findOrFail($id);

        $this->seo(title: 'Edit Pricing Category — Admin');
        $this->breadcrumbs([['title' => 'Pricing Categories', 'href' => route('admin.pricing-category.index')], ['title' => 'Edit']]);

        return $this->render('pricing/admin/category/edit', compact('data'));
    }

    public function update(PricingCategoryRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = PricingCategory::findOrFail($id);
        $data->title = $request->title;
        // Slug intentionally never changes after creation to preserve URLs.
        $data->sort_order = $request->sort_order ?? $data->sort_order;
        $data->is_active = $request->is_active;
        $data->update();

        return $this->respond('admin.pricing-category.index', 'Pricing category updated successfully');
    }

    public function destroy(PricingCategory $pricingCategory): RedirectResponse|JsonResponse
    {
        $pricingCategory->delete();

        return $this->respond('admin.pricing-category.index', 'Pricing category deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:pricing_categories,id',
        ]);

        foreach ($request->ids as $position => $id) {
            PricingCategory::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $slug = Str::slug($slug);
        $slug = $slug !== '' ? $slug : Str::random(8);

        $exists = fn (string $candidate) => PricingCategory::where('slug', $candidate)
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
