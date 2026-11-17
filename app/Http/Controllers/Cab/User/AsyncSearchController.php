<?php

namespace App\Http\Controllers\Cab\User;

use App\Http\Controllers\Controller;
use App\Models\Cab\CabCity;
use App\Models\Cab\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AsyncSearchController extends Controller
{
    public function cities(Request $request): JsonResponse
    {
        return $this->search($request, CabCity::query());
    }

    public function vehicles(Request $request): JsonResponse
    {
        return $this->search($request, Vehicle::query());
    }

    private function search(Request $request, $query): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        if ($term === '') {
            return response()->json(['results' => []]);
        }

        $escaped = '%'.addcslashes($term, '%_\\').'%';

        $results = $query
            ->select(['id', 'name'])
            ->whereIsActive(1)
            ->where(fn ($q) => ctype_digit($term)
                ? $q->where('id', (int) $term)
                : $q->where('name', 'like', $escaped))
            ->orderBy('id')
            ->limit(30)
            ->get()
            ->map(fn ($record): array => ['id' => $record->id, 'label' => $record->name]);

        return response()->json(['results' => $results]);
    }
}
