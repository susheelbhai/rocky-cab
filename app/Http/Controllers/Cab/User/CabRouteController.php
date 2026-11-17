<?php

namespace App\Http\Controllers\Cab\User;

use App\Enums\Cab\TripType;
use App\Http\Controllers\Controller;
use App\Models\Cab\CabRoute;
use App\Services\Cab\CabWhatsAppMessage;
use App\Services\Cab\CityOptions;
use App\Services\Cab\FareTable;
use App\Services\Cab\RouteSearch;
use App\Services\Cab\VehicleOptions;
use Illuminate\Http\Request;

class CabRouteController extends Controller
{
    public function index(Request $request, RouteSearch $search)
    {
        $term = trim((string) $request->query('q', ''));

        $data = $search->query($term)
            ->paginate(12)
            ->withQueryString()
            ->through(fn (CabRoute $route): array => $this->card($route));

        $filters = ['q' => $term];
        $paginationType = config('versionSwitcher.pagination.user.cab_routes', 'load_more');
        $sections = config('versionSwitcher.cab_routes', []);
        $emptyState = [
            'message' => $term !== '' ? 'No routes match "'.$term.'".' : 'No routes are available yet.',
            'cta_label' => 'Request a booking',
            'cta_url' => route('home').'#booking',
        ];

        $this->seo(
            title: 'Cab Routes | '.config('app.name'),
            description: 'Browse outstation cab routes with distance, duration and starting fares.',
            canonical: route('cab.routes.index'),
        );

        return $this->paginateOrRender('cab/user/routes/index', compact('data', 'filters', 'paginationType', 'sections', 'emptyState'));
    }

    public function show(
        string $slug,
        FareTable $fares,
        CityOptions $cities,
        VehicleOptions $vehicles,
        CabWhatsAppMessage $whatsapp,
    ) {
        $route = CabRoute::query()
            ->whereIsActive(1)
            ->whereSlug($slug)
            ->with(['pickupCity', 'dropCity'])
            ->firstOrFail();

        $data = $this->card($route) + [
            'description' => $route->description,
            'travel_tips' => $route->travel_tips,
        ];

        $fareRows = $fares->forRoute($route);

        $relatedRoutes = CabRoute::query()
            ->whereIsActive(1)
            ->where('pickup_city_id', $route->pickup_city_id)
            ->where('id', '!=', $route->id)
            ->with(['pickupCity', 'dropCity'])
            ->orderBy('sort_order')
            ->latest('id')
            ->limit(4)
            ->get()
            ->map(fn (CabRoute $related): array => $this->card($related))
            ->all();

        $pickupId = (string) $route->pickup_city_id;
        $dropId = (string) $route->drop_city_id;
        $booking = [
            'defaults' => [
                'cab_route_id' => $route->id,
                'pickup_city_id' => $route->pickup_city_id,
                'drop_city_id' => $route->drop_city_id,
                'vehicle_id' => null,
            ],
            'pickupSource' => $cities->selectSource($pickupId),
            'dropSource' => $cities->selectSource($dropId),
            'vehicleSource' => $vehicles->selectSource(),
            'tripTypeOptions' => TripType::options(),
        ];

        $whatsappMessage = $whatsapp->make($route->title);
        $sections = config('versionSwitcher.cab_route_detail', []);

        $this->seo(
            title: $route->seo_title,
            description: 'Book a cab from '.$route->title.'. '.$route->distance_label.', about '.$route->duration_label.', starting '.$route->starting_fare_formatted.'.',
            canonical: route('cab.routes.show', $route->slug),
        );

        return $this->render('cab/user/routes/show', compact('data', 'fareRows', 'relatedRoutes', 'booking', 'whatsappMessage', 'sections'));
    }

    /**
     * @return array<string, mixed>
     */
    private function card(CabRoute $route): array
    {
        return [
            'id' => $route->id,
            'slug' => $route->slug,
            'title' => $route->title,
            'pickup_city' => $route->pickupCity?->name,
            'drop_city' => $route->dropCity?->name,
            'distance_label' => $route->distance_label,
            'duration_label' => $route->duration_label,
            'starting_fare_formatted' => $route->starting_fare_formatted,
            'is_featured' => $route->is_featured,
            'url' => route('cab.routes.show', $route->slug),
        ];
    }
}
