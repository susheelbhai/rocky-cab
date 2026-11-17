<?php

namespace App\Http\Controllers\Cab\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cab\CabCityRequest;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CabCityController extends Controller
{
    public function index()
    {
        $data = CabCity::query()
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (CabCity $city): array => [
                'id' => $city->id,
                'name' => $city->name,
                'slug' => $city->slug,
                'sort_order' => $city->sort_order,
                'is_active' => (int) $city->is_active,
                'created_date' => $city->created_date,
            ]);

        $this->seo(title: 'Cab Cities — Admin');
        $this->breadcrumbs([['title' => 'Cities']]);

        return $this->render('cab/admin/cities/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create City — Admin');
        $this->breadcrumbs([['title' => 'Cities', 'href' => route('admin.cab.cities.index')], ['title' => 'Create']]);

        return $this->render('cab/admin/cities/create');
    }

    public function store(CabCityRequest $request): RedirectResponse|JsonResponse
    {
        $city = new CabCity;
        $city->name = $request->name;
        $city->slug = $request->slug ?: $this->uniqueSlug($request->name);
        $city->sort_order = $request->sort_order ?? 0;
        $city->is_active = $request->is_active ?? 1;
        $city->save();

        return $this->respond('admin.cab.cities.index', 'City created successfully');
    }

    public function show($id)
    {
        $city = CabCity::findOrFail($id);

        $data = [
            'id' => $city->id,
            'name' => $city->name,
            'slug' => $city->slug,
            'sort_order' => $city->sort_order,
            'is_active' => (int) $city->is_active,
            'created_date_time' => $city->created_date_time,
        ];

        $this->seo(title: "{$city->name} — Admin");
        $this->breadcrumbs([['title' => 'Cities', 'href' => route('admin.cab.cities.index')], ['title' => 'Detail']]);

        return $this->render('cab/admin/cities/show', compact('data'));
    }

    public function edit($id)
    {
        $city = CabCity::findOrFail($id);

        $data = [
            'id' => $city->id,
            'name' => $city->name,
            'slug' => $city->slug,
            'sort_order' => $city->sort_order,
            'is_active' => (int) $city->is_active,
        ];

        $this->seo(title: 'Edit City — Admin');
        $this->breadcrumbs([['title' => 'Cities', 'href' => route('admin.cab.cities.index')], ['title' => 'Edit']]);

        return $this->render('cab/admin/cities/edit', compact('data'));
    }

    public function update(CabCityRequest $request, $id): RedirectResponse|JsonResponse
    {
        $city = CabCity::findOrFail($id);
        $city->name = $request->name;
        $city->slug = $request->slug ?: $city->slug;
        $city->sort_order = $request->sort_order ?? $city->sort_order;
        $city->is_active = $request->is_active ?? $city->is_active;
        $city->save();

        return $this->respond('admin.cab.cities.index', 'City updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        $city = CabCity::findOrFail($id);

        $hasDependants = CabRoute::where('pickup_city_id', $city->id)->orWhere('drop_city_id', $city->id)->exists()
            || BookingEnquiry::where('pickup_city_id', $city->id)->orWhere('drop_city_id', $city->id)->exists();

        if ($hasDependants) {
            return $this->respond('back', 'This city is used by routes or booking enquiries and cannot be deleted.', [], 422);
        }

        $city->delete();

        return $this->respond('admin.cab.cities.index', 'City deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:cab_cities,id',
        ]);

        foreach ($request->ids as $position => $id) {
            CabCity::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'city';
        $slug = $base;
        $suffix = 2;

        while (CabCity::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
