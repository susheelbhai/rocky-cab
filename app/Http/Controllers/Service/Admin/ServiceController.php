<?php

namespace App\Http\Controllers\Service\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\ServiceRequest;
use App\Models\Service\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $data = Service::orderBy('sort_order')->latest('id')->with('media')->paginate(15)->through(fn ($service) => [
            'id' => $service->id,
            'title' => $service->title,
            'category' => $service->category,
            'short_description' => $service->short_description,
            'slug' => $service->slug,
            'is_active' => $service->is_active,
            'sort_order' => $service->sort_order,
            'display_img' => $service->getFirstMediaUrl('display_img'),
            'created_date' => $service->created_date,
        ]);

        $this->seo(title: 'Services — Admin');

        $this->breadcrumbs([['title' => 'Service']]);

        return $this->render('service/admin/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Service — Admin');

        $this->breadcrumbs([['title' => 'Service', 'href' => route('admin.service.index')], ['title' => 'Create']]);

        return $this->render('service/admin/create');
    }

    public function store(ServiceRequest $request): RedirectResponse|JsonResponse
    {
        $data = new Service;

        $data->title = $request->title;
        $data->slug = $this->uniqueSlug(Str::slug($request->title));
        $data->category = $request->category;
        $data->short_description = $request->short_description;
        $data->long_description1 = $request->long_description1;
        $data->long_description2 = $request->long_description2;
        $data->long_description3 = $request->long_description3;
        $data->tags = $request->tags;
        $data->is_active = $request->is_active;
        $data->sort_order = $request->sort_order ?? 0;
        $data->save();

        if ($request->hasFile('display_img')) {
            $data->addMediaFromRequest('display_img')
                ->toMediaCollection('display_img');
        }

        return $this->respond('admin.service.index', 'New service created successfully');
    }

    public function show($id)
    {
        $data = Service::findOrFail($id);

        $this->seo(title: "{$data->title} — Admin");

        $this->breadcrumbs([['title' => 'Service', 'href' => route('admin.service.index')], ['title' => 'Detail']]);

        return $this->render('service/admin/show', compact('data'));
    }

    public function edit($id)
    {
        $data = Service::findOrFail($id);

        $this->seo(title: 'Edit Service — Admin');

        $this->breadcrumbs([['title' => 'Service', 'href' => route('admin.service.index')], ['title' => 'Edit']]);

        return $this->render('service/admin/edit', compact('data'));
    }

    public function update(ServiceRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = Service::findOrFail($id);

        $data->title = $request->title;
        // Slug is intentionally never updated after creation to preserve SEO URLs.
        $data->category = $request->category;
        $data->short_description = $request->short_description;
        $data->long_description1 = $request->long_description1;
        $data->long_description2 = $request->long_description2;
        $data->long_description3 = $request->long_description3;
        $data->tags = $request->tags;
        $data->is_active = $request->is_active;
        $data->sort_order = $request->sort_order ?? $data->sort_order;
        $data->update();

        if ($request->hasFile('display_img')) {
            $data->clearMediaCollection('display_img');
            $data->addMediaFromRequest('display_img')
                ->toMediaCollection('display_img');
        }

        return $this->respond('admin.service.index', 'Service data updated successfully');
    }

    public function destroy(Service $service): RedirectResponse|JsonResponse
    {
        $service->delete();

        return $this->respond('admin.service.index', 'Service deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:services,id',
        ]);

        foreach ($request->ids as $position => $id) {
            Service::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    /**
     * Generate a unique slug for services.
     */
    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $slug = Str::slug($slug);
        $slug = $slug !== '' ? $slug : Str::random(8);

        $query = Service::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if (! $query->exists()) {
            return $slug;
        }

        for ($i = 2; $i <= 1000; $i++) {
            $candidate = "{$slug}-{$i}";
            $q = Service::where('slug', $candidate);
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
            if (! $q->exists()) {
                return $candidate;
            }
        }

        return $slug.'-'.Str::random(6);
    }
}
