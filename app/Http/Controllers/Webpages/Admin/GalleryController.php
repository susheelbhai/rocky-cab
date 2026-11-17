<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\GalleryRequest;
use App\Models\Common\MediaInternal;
use App\Models\Webpages\Gallery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class GalleryController extends Controller
{
    public function index()
    {
        $data = Gallery::with('media')->latest('id')->paginate(15)->through(function ($product) {
            $media = $product->getMedia('images');

            return [
                ...$product->toArray(),
                'thumbnail' => $media->first()?->getUrl('thumb'),
                'images' => $media->map(fn ($m) => $m->getUrl()),
            ];
        });

        $this->seo(title: 'Gallery — Admin');

        $this->breadcrumbs([['title' => 'Gallery']]);

        return $this->render('webpages/admin/gallery/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Gallery — Admin');

        $this->breadcrumbs([['title' => 'Gallery', 'href' => route('admin.gallery.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/gallery/create');
    }

    public function store(GalleryRequest $request): RedirectResponse|JsonResponse
    {
        $data = new Gallery;
        $data->title = $request->title;
        $data->description = $request->description;
        $data->save();
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $data->addMedia($file)
                    ->toMediaCollection('images');
            }
        }

        return $this->respond('admin.gallery.index', 'New gallery created successfully');
    }

    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        $media = $gallery->getMedia('images');
        $data = [
            ...$gallery->toArray(),
            'thumbnail' => $media->first()?->getUrl('thumb'),
            'images' => $media->map(fn ($m) => $m->getUrl()),
            'media' => $media->map(function ($m) {
                return [
                    ...$m->toArray(),
                    'generated_conversions' => $m->getSortedConversions(),
                ];
            }),
        ];

        $this->seo(title: 'Gallery Detail — Admin');

        $this->breadcrumbs([['title' => 'Gallery', 'href' => route('admin.gallery.index')], ['title' => 'View']]);

        return $this->render('webpages/admin/gallery/show', compact('data'));
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        $media = $gallery->getMedia('images');
        $data = [
            ...$gallery->toArray(),
            'thumbnail' => $media->first()?->getUrl('thumb'),
            'images' => $media->map(fn ($m) => $m->getUrl()),
            'media' => $media,
        ];

        $this->seo(title: 'Edit Gallery — Admin');

        $this->breadcrumbs([['title' => 'Gallery', 'href' => route('admin.gallery.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/gallery/edit', compact('data'));
    }

    public function update(GalleryRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = Gallery::findOrFail($id);

        $data->title = $request->title;
        $data->description = $request->description;
        $data->save();
        if ($request->has('deleted_images_ids') && is_array($request->deleted_images_ids)) {
            $mediaItems = MediaInternal::whereIn('id', $request->deleted_images_ids)
                ->where('model_type', Gallery::class)
                ->where('model_id', $data->id)
                ->get();

            foreach ($mediaItems as $media) {
                $media->delete(); // This triggers Spatie's cleanup and deletes actual files
            }
        }
        // Add new images if uploaded
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $data->addMedia($file)
                    ->toMediaCollection('images');
            }
        }

        return $this->respond('admin.gallery.index', 'Gallery updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        try {
            $gallery = Gallery::findOrFail($id);
            $gallery->clearMediaCollection('images');
            $gallery->delete();

            return $this->respond('admin.gallery.index', 'Gallery deleted successfully');
        } catch (\Exception $e) {
            $renderType = request()->attributes->get('render_type');
            if ($renderType === 'json') {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete gallery: '.$e->getMessage(),
                    'status_code' => 422,
                ], 422);
            }

            return $this->respond('back', 'Failed to delete gallery: '.$e->getMessage(), [], 422);
        }
    }
}
