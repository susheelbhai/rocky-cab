<?php

namespace App\Http\Controllers\Cab\User;

use App\Enums\Cab\TripType;
use App\Enums\Cab\VehicleCategory;
use App\Http\Controllers\Controller;
use App\Models\Cab\Vehicle;
use App\Services\Cab\CabWhatsAppMessage;
use App\Services\Cab\CityOptions;
use App\Services\Cab\VehicleOptions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', Rule::enum(VehicleCategory::class)],
        ]);
        $category = $validated['category'] ?? null;

        $data = Vehicle::query()
            ->whereIsActive(1)
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Vehicle $vehicle): array => $this->card($vehicle));

        $filters = ['category' => $category];
        $categories = VehicleCategory::options();
        $paginationType = config('versionSwitcher.pagination.user.cab_fleet', 'classic');
        $sections = config('versionSwitcher.cab_fleet', []);

        $this->seo(
            title: 'Our Fleet | '.config('app.name'),
            description: 'Choose from hatchbacks, sedans, SUVs and tempo travellers.',
            canonical: route('cab.fleet.index'),
        );

        return $this->paginateOrRender('cab/user/fleet/index', compact('data', 'filters', 'categories', 'paginationType', 'sections'));
    }

    public function show(
        string $slug,
        CityOptions $cities,
        VehicleOptions $vehicles,
        CabWhatsAppMessage $whatsapp,
    ) {
        $vehicle = Vehicle::query()->whereIsActive(1)->whereSlug($slug)->firstOrFail();

        $data = $this->card($vehicle) + [
            'description' => $vehicle->description,
            'gallery' => $vehicle->gallery_images,
            'specs' => [
                ['label' => 'Category', 'value' => $vehicle->category_label],
                ['label' => 'Seats', 'value' => (string) $vehicle->seats],
                ['label' => 'Luggage', 'value' => (string) $vehicle->luggage_capacity],
                ['label' => 'Air conditioning', 'value' => $vehicle->has_ac ? 'Yes' : 'No'],
                ['label' => 'Rate', 'value' => $vehicle->rate_per_km_formatted],
            ],
            'features' => $vehicle->features ?? [],
            'inclusions' => $vehicle->inclusions ?? [],
            'exclusions' => $vehicle->exclusions ?? [],
        ];

        $booking = [
            'defaults' => [
                'cab_route_id' => null,
                'pickup_city_id' => null,
                'drop_city_id' => null,
                'vehicle_id' => $vehicle->id,
            ],
            'pickupSource' => $cities->selectSource(),
            'dropSource' => $cities->selectSource(),
            'vehicleSource' => $vehicles->selectSource((string) $vehicle->id),
            'tripTypeOptions' => TripType::options(),
        ];

        $whatsappMessage = $whatsapp->make($vehicle->name);
        $sections = config('versionSwitcher.cab_fleet_detail', []);

        $this->seo(
            title: $vehicle->name.' Cab Hire | '.config('app.name'),
            description: $vehicle->name.' - '.$vehicle->seats.' seats, '.$vehicle->rate_per_km_formatted.'.',
            canonical: route('cab.fleet.show', $vehicle->slug),
        );

        return $this->render('cab/user/fleet/show', compact('data', 'booking', 'whatsappMessage', 'sections'));
    }

    /**
     * @return array<string, mixed>
     */
    private function card(Vehicle $vehicle): array
    {
        return [
            'id' => $vehicle->id,
            'slug' => $vehicle->slug,
            'name' => $vehicle->name,
            'category' => $vehicle->category,
            'category_label' => $vehicle->category_label,
            'seats' => $vehicle->seats,
            'has_ac' => $vehicle->has_ac,
            'rate_per_km_formatted' => $vehicle->rate_per_km_formatted,
            'display_img' => $vehicle->display_img,
            'url' => route('cab.fleet.show', $vehicle->slug),
        ];
    }
}
