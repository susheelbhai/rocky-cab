<?php

namespace App\Http\Controllers\Cab\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cab\FareEstimateRequest;
use App\Models\Cab\CabRoute;
use App\Models\Cab\FareEstimate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class FareEstimateController extends Controller
{
    public function sync(FareEstimateRequest $request, $id): RedirectResponse|JsonResponse
    {
        $route = CabRoute::findOrFail($id);

        foreach ($request->validated('fares') as $fare) {
            FareEstimate::updateOrCreate(
                ['cab_route_id' => $route->id, 'vehicle_id' => $fare['vehicle_id']],
                ['amount' => $fare['amount']],
            );
        }

        return $this->respond('back', 'Fares updated successfully');
    }
}
