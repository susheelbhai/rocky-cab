<?php

namespace App\Http\Controllers\Cab\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cab\CabRouteRequest;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;
use App\Services\Cab\CityOptions;
use App\Services\Cab\SlugBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CabRouteController extends Controller
{
    public function index()
    {
        $data = CabRoute::query()
            ->with(['pickupCity:id,name', 'dropCity:id,name'])
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (CabRoute $route): array => [
                'id' => $route->id,
                'title' => $route->title,
                'slug' => $route->slug,
                'distance_label' => $route->distance_label,
                'duration_label' => $route->duration_label,
                'starting_fare_formatted' => $route->starting_fare_formatted,
                'sort_order' => $route->sort_order,
                'is_featured' => (int) $route->is_featured,
                'is_active' => (int) $route->is_active,
                'created_date' => $route->created_date,
            ]);

        $this->seo(title: 'Cab Routes — Admin');
        $this->breadcrumbs([['title' => 'Routes']]);

        return $this->render('cab/admin/routes/index', compact('data'));
    }

    public function create(CityOptions $cityOptions)
    {
        $this->seo(title: 'Create Route — Admin');
        $this->breadcrumbs([['title' => 'Routes', 'href' => route('admin.cab.routes.index')], ['title' => 'Create']]);

        return $this->render('cab/admin/routes/create', [
            'pickupCitySource' => $cityOptions->selectSource(),
            'dropCitySource' => $cityOptions->selectSource(),
        ]);
    }

    public function store(CabRouteRequest $request): RedirectResponse|JsonResponse
    {
        $route = new CabRoute;
        $this->fill($route, $request);
        $route->slug = $request->slug ?: $this->uniqueSlug((int) $request->pickup_city_id, (int) $request->drop_city_id);
        $route->sort_order = $request->sort_order ?? 0;
        $route->is_active = $request->is_active ?? 1;
        $route->is_featured = $request->is_featured ?? 0;
        $route->save();

        return $this->respond('admin.cab.routes.index', 'Route created successfully');
    }

    public function show($id)
    {
        $route = CabRoute::with(['pickupCity:id,name', 'dropCity:id,name', 'fareEstimates.vehicle:id,name'])->findOrFail($id);

        $data = [
            'id' => $route->id,
            'title' => $route->title,
            'slug' => $route->slug,
            'distance_label' => $route->distance_label,
            'duration_label' => $route->duration_label,
            'starting_fare_formatted' => $route->starting_fare_formatted,
            'description' => $route->description,
            'travel_tips' => $route->travel_tips,
            'sort_order' => $route->sort_order,
            'is_featured' => (int) $route->is_featured,
            'is_active' => (int) $route->is_active,
            'created_date_time' => $route->created_date_time,
            'fares' => $route->fareEstimates->map(fn ($fare): array => [
                'vehicle' => $fare->vehicle?->name,
                'amount_formatted' => $fare->amount_formatted,
            ])->values(),
        ];

        $this->seo(title: "{$route->title} — Admin");
        $this->breadcrumbs([['title' => 'Routes', 'href' => route('admin.cab.routes.index')], ['title' => 'Detail']]);

        return $this->render('cab/admin/routes/show', compact('data'));
    }

    public function edit($id, CityOptions $cityOptions)
    {
        $route = CabRoute::with('fareEstimates')->findOrFail($id);
        $amounts = $route->fareEstimates->pluck('amount', 'vehicle_id');

        $data = [
            'id' => $route->id,
            'pickup_city_id' => $route->pickup_city_id,
            'drop_city_id' => $route->drop_city_id,
            'slug' => $route->slug,
            'distance_km' => $route->distance_km,
            'duration_minutes' => $route->duration_minutes,
            'starting_fare' => $route->starting_fare,
            'description' => $route->description,
            'travel_tips' => $route->travel_tips ?? '',
            'sort_order' => $route->sort_order,
            'is_featured' => (int) $route->is_featured,
            'is_active' => (int) $route->is_active,
        ];

        $fares = Vehicle::query()
            ->orderBy('sort_order')
            ->latest('id')
            ->get(['id', 'name'])
            ->map(fn (Vehicle $vehicle): array => [
                'vehicle_id' => $vehicle->id,
                'vehicle_name' => $vehicle->name,
                'amount' => $amounts->get($vehicle->id),
            ])
            ->values();

        $this->seo(title: 'Edit Route — Admin');
        $this->breadcrumbs([['title' => 'Routes', 'href' => route('admin.cab.routes.index')], ['title' => 'Edit']]);

        return $this->render('cab/admin/routes/edit', [
            'data' => $data,
            'fares' => $fares,
            'pickupCitySource' => $cityOptions->selectSource((string) $route->pickup_city_id),
            'dropCitySource' => $cityOptions->selectSource((string) $route->drop_city_id),
        ]);
    }

    public function update(CabRouteRequest $request, $id): RedirectResponse|JsonResponse
    {
        $route = CabRoute::findOrFail($id);
        $this->fill($route, $request);
        $route->slug = $request->slug ?: $route->slug;
        $route->sort_order = $request->sort_order ?? $route->sort_order;
        $route->is_active = $request->is_active ?? $route->is_active;
        $route->is_featured = $request->is_featured ?? $route->is_featured;
        $route->save();

        return $this->respond('admin.cab.routes.index', 'Route updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        CabRoute::findOrFail($id)->delete();

        return $this->respond('admin.cab.routes.index', 'Route deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:cab_routes,id',
        ]);

        foreach ($request->ids as $position => $id) {
            CabRoute::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    private function fill(CabRoute $route, CabRouteRequest $request): void
    {
        $route->pickup_city_id = $request->pickup_city_id;
        $route->drop_city_id = $request->drop_city_id;
        $route->distance_km = $request->distance_km;
        $route->duration_minutes = $request->duration_minutes;
        $route->starting_fare = $request->starting_fare;
        $route->description = $request->description;
        $route->travel_tips = $request->travel_tips;
    }

    private function uniqueSlug(int $pickupId, int $dropId): string
    {
        return SlugBuilder::forRoute(
            (string) CabCity::whereKey($pickupId)->value('name'),
            (string) CabCity::whereKey($dropId)->value('name'),
            fn (string $slug): bool => CabRoute::where('slug', $slug)->exists(),
        );
    }
}
