<?php

namespace App\Http\Controllers\Cab\Admin;

use App\Enums\Cab\VehicleCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cab\VehicleRequest;
use App\Models\Cab\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function index()
    {
        $data = Vehicle::query()
            ->with('media')
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Vehicle $vehicle): array => [
                'id' => $vehicle->id,
                'name' => $vehicle->name,
                'category_label' => $vehicle->category_label,
                'seats' => $vehicle->seats,
                'rate_per_km_formatted' => $vehicle->rate_per_km_formatted,
                'display_img' => $vehicle->display_img,
                'sort_order' => $vehicle->sort_order,
                'is_featured' => (int) $vehicle->is_featured,
                'is_active' => (int) $vehicle->is_active,
                'created_date' => $vehicle->created_date,
            ]);

        $this->seo(title: 'Cab Vehicles — Admin');
        $this->breadcrumbs([['title' => 'Vehicles']]);

        return $this->render('cab/admin/vehicles/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Vehicle — Admin');
        $this->breadcrumbs([['title' => 'Vehicles', 'href' => route('admin.cab.vehicles.index')], ['title' => 'Create']]);

        return $this->render('cab/admin/vehicles/create', [
            'categoryOptions' => VehicleCategory::options(),
        ]);
    }

    public function store(VehicleRequest $request): RedirectResponse|JsonResponse
    {
        $vehicle = new Vehicle;
        $this->fill($vehicle, $request);
        $vehicle->slug = $request->slug ?: $this->uniqueSlug($request->name);
        $vehicle->sort_order = $request->sort_order ?? 0;
        $vehicle->is_active = $request->is_active ?? 1;
        $vehicle->is_featured = $request->is_featured ?? 0;
        $vehicle->has_ac = $request->has_ac ?? 1;
        $vehicle->save();

        $this->storeMedia($vehicle, $request);

        return $this->respond('admin.cab.vehicles.index', 'Vehicle created successfully');
    }

    public function show($id)
    {
        $vehicle = Vehicle::with('media')->findOrFail($id);

        $data = [
            'id' => $vehicle->id,
            'name' => $vehicle->name,
            'slug' => $vehicle->slug,
            'category_label' => $vehicle->category_label,
            'seats' => $vehicle->seats,
            'luggage_capacity' => $vehicle->luggage_capacity,
            'has_ac' => (int) $vehicle->has_ac,
            'rate_per_km_formatted' => $vehicle->rate_per_km_formatted,
            'features' => $vehicle->features ?? [],
            'inclusions' => $vehicle->inclusions ?? [],
            'exclusions' => $vehicle->exclusions ?? [],
            'description' => $vehicle->description,
            'display_img' => $vehicle->display_img,
            'gallery_images' => $vehicle->gallery_images,
            'sort_order' => $vehicle->sort_order,
            'is_featured' => (int) $vehicle->is_featured,
            'is_active' => (int) $vehicle->is_active,
            'created_date_time' => $vehicle->created_date_time,
        ];

        $this->seo(title: "{$vehicle->name} — Admin");
        $this->breadcrumbs([['title' => 'Vehicles', 'href' => route('admin.cab.vehicles.index')], ['title' => 'Detail']]);

        return $this->render('cab/admin/vehicles/show', compact('data'));
    }

    public function edit($id)
    {
        $vehicle = Vehicle::with('media')->findOrFail($id);

        $data = [
            'id' => $vehicle->id,
            'name' => $vehicle->name,
            'slug' => $vehicle->slug,
            'category' => $vehicle->category,
            'seats' => $vehicle->seats,
            'luggage_capacity' => $vehicle->luggage_capacity,
            'has_ac' => (int) $vehicle->has_ac,
            'rate_per_km' => $vehicle->rate_per_km,
            'features' => $vehicle->features ?? [],
            'inclusions' => $vehicle->inclusions ?? [],
            'exclusions' => $vehicle->exclusions ?? [],
            'description' => $vehicle->description ?? '',
            'image' => $vehicle->display_img,
            'gallery_images' => $vehicle->gallery_images,
            'sort_order' => $vehicle->sort_order,
            'is_featured' => (int) $vehicle->is_featured,
            'is_active' => (int) $vehicle->is_active,
        ];

        $this->seo(title: 'Edit Vehicle — Admin');
        $this->breadcrumbs([['title' => 'Vehicles', 'href' => route('admin.cab.vehicles.index')], ['title' => 'Edit']]);

        return $this->render('cab/admin/vehicles/edit', [
            'data' => $data,
            'categoryOptions' => VehicleCategory::options(),
        ]);
    }

    public function update(VehicleRequest $request, $id): RedirectResponse|JsonResponse
    {
        $vehicle = Vehicle::findOrFail($id);
        $this->fill($vehicle, $request);
        $vehicle->slug = $request->slug ?: $vehicle->slug;
        $vehicle->sort_order = $request->sort_order ?? $vehicle->sort_order;
        $vehicle->is_active = $request->is_active ?? $vehicle->is_active;
        $vehicle->is_featured = $request->is_featured ?? $vehicle->is_featured;
        $vehicle->has_ac = $request->has_ac ?? $vehicle->has_ac;
        $vehicle->save();

        $this->storeMedia($vehicle, $request);

        return $this->respond('admin.cab.vehicles.index', 'Vehicle updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->clearMediaCollection('image');
        $vehicle->clearMediaCollection('gallery');
        $vehicle->delete();

        return $this->respond('admin.cab.vehicles.index', 'Vehicle deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:cab_vehicles,id',
        ]);

        foreach ($request->ids as $position => $id) {
            Vehicle::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    private function fill(Vehicle $vehicle, VehicleRequest $request): void
    {
        $vehicle->name = $request->name;
        $vehicle->category = $request->category;
        $vehicle->seats = $request->seats;
        $vehicle->luggage_capacity = $request->luggage_capacity ?? 0;
        $vehicle->rate_per_km = $request->rate_per_km;
        $vehicle->features = array_values($request->input('features', []));
        $vehicle->inclusions = array_values($request->input('inclusions', []));
        $vehicle->exclusions = array_values($request->input('exclusions', []));
        $vehicle->description = $request->description;
    }

    private function storeMedia(Vehicle $vehicle, VehicleRequest $request): void
    {
        if ($request->hasFile('image')) {
            $vehicle->clearMediaCollection('image');
            $vehicle->addMediaFromRequest('image')->toMediaCollection('image');
        }

        $files = array_filter(
            (array) $request->file('gallery', []),
            fn ($file) => $file instanceof \Illuminate\Http\UploadedFile && $file->isValid(),
        );

        if ($files !== []) {
            $vehicle->clearMediaCollection('gallery');
            foreach ($files as $file) {
                $vehicle->addMedia($file)->toMediaCollection('gallery');
            }
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'vehicle';
        $slug = $base;
        $suffix = 2;

        while (Vehicle::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
