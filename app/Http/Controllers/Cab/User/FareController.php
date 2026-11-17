<?php

namespace App\Http\Controllers\Cab\User;

use App\Http\Controllers\Controller;
use App\Services\Cab\FareTable;

class FareController extends Controller
{
    public function index(FareTable $fares)
    {
        $perKmRates = $fares->perKmRates();
        $routeFares = $fares->featuredRouteFares();
        $disclaimer = (string) config('app.fare_disclaimer', '');

        $this->seo(
            title: 'Cab Fares | '.config('app.name'),
            description: 'Per-kilometre rates and fare estimates for popular routes.',
            canonical: route('cab.fares'),
        );

        return $this->render('cab/user/fares/index', compact('perKmRates', 'routeFares', 'disclaimer'));
    }
}
