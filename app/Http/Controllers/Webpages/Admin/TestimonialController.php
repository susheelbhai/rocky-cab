<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\TestimonialRequest;
use App\Models\Webpages\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = Testimonial::with('media')->when($search, function ($query, string $search): void {
            $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('organisation', 'like', "%{$escaped}%")
                    ->orWhere('designation', 'like', "%{$escaped}%");
            });
        })
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(function ($testimonial) {
                return [
                    'id' => $testimonial->id,
                    'name' => $testimonial->name,
                    'designation' => $testimonial->designation,
                    'organisation' => $testimonial->organisation,
                    'message' => $testimonial->message,
                    'is_active' => $testimonial->is_active,
                    'image' => $testimonial->image,
                    'image_thumb' => $testimonial->getFirstMediaUrl('image', 'thumb'),
                ];
            });

        $this->seo(title: 'Testimonials — Admin');

        $this->breadcrumbs([['title' => 'Testimonial']]);

        return $this->render('webpages/admin/testimonial/index', [
            'data' => $data,
            'filters' => ['search' => $search],
        ]);
    }

    public function create()
    {
        $this->seo(title: 'Create Testimonial — Admin');

        $this->breadcrumbs([['title' => 'Testimonial', 'href' => route('admin.testimonial.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/testimonial/create');
    }

    public function store(TestimonialRequest $request): RedirectResponse|JsonResponse
    {
        $testimonial = new Testimonial;

        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->organisation = $request->organisation;
        $testimonial->message = $request->message;
        $testimonial->is_active = $request->is_active;
        $testimonial->save();

        if ($request->hasFile('image')) {
            $testimonial->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }

        return $this->respond('admin.testimonial.index', 'New testimonial created successfully');
    }

    public function show($id)
    {
        $data = Testimonial::findOrFail($id);

        $this->seo(title: "{$data->name} — Admin");

        $this->breadcrumbs([['title' => 'Testimonial', 'href' => route('admin.testimonial.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/testimonial/show', compact('data'));
    }

    public function edit($id)
    {
        $data = Testimonial::findOrFail($id);

        $this->seo(title: 'Edit Testimonial — Admin');

        $this->breadcrumbs([['title' => 'Testimonial', 'href' => route('admin.testimonial.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/testimonial/edit', compact('data'));
    }

    public function update(TestimonialRequest $request, $id): RedirectResponse|JsonResponse
    {
        // Validation handled by TestimonialRequest
        $testimonial = Testimonial::findOrFail($id);

        $testimonial->name = $request->name;
        $testimonial->designation = $request->designation;
        $testimonial->organisation = $request->organisation;
        $testimonial->message = $request->message;
        $testimonial->is_active = $request->is_active;
        $testimonial->update();

        if ($request->hasFile('image')) {
            $testimonial->clearMediaCollection('image');
            $testimonial->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }

        return $this->respond('admin.testimonial.index', 'Testimonial updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->clearMediaCollection('image');
        $testimonial->delete();

        return $this->respond('admin.testimonial.index', 'Testimonial deleted successfully');
    }
}
