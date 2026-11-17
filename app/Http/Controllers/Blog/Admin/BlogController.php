<?php

namespace App\Http\Controllers\Blog\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\BlogRequest;
use App\Models\Blog\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $data = Blog::with('media')->orderBy('sort_order')->latest('id')->paginate(15)->through(function ($blog) {
            return [
                'id' => $blog->id,
                'title' => $blog->title,
                'category' => $blog->category,
                'short_description' => $blog->short_description,
                'slug' => $blog->slug,
                'is_active' => $blog->is_active,
                'sort_order' => $blog->sort_order,
                'display_img' => $blog->getFirstMediaUrl('display_img'),
            ];
        });

        $this->seo(title: 'Blogs — Admin');

        $this->breadcrumbs([['title' => 'Blog']]);

        return $this->render('blog/admin/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Blog — Admin');

        $this->breadcrumbs([['title' => 'Blog', 'href' => route('admin.blog.index')], ['title' => 'Create']]);

        return $this->render('blog/admin/create');
    }

    public function store(BlogRequest $request): RedirectResponse|JsonResponse
    {
        $data = new Blog;
        $data->title = $request->title;
        $data->slug = $this->uniqueSlug(Str::slug($request->title));
        $data->category = $request->category;
        $data->author = $request->author;
        $data->short_description = $request->short_description;
        $data->long_description1 = $request->long_description1;
        $data->long_description2 = $request->long_description2;
        $data->long_description3 = $request->long_description3;
        $data->highlighted_text1 = $request->highlighted_text1;
        $data->highlighted_text2 = $request->highlighted_text2;
        $data->ad_url = $request->ad_url;
        $data->tags = $request->tags;
        $data->is_active = $request->is_active ?? 1;
        $data->sort_order = $request->sort_order ?? 0;
        $data->save();

        if ($request->hasFile('display_img')) {
            $data->addMediaFromRequest('display_img')
                ->toMediaCollection('display_img');
        }

        if ($request->hasFile('ad_img')) {
            $data->addMediaFromRequest('ad_img')
                ->toMediaCollection('ad_img');
        }

        return $this->respond('admin.blog.index', 'New blog created successfully');
    }

    public function show($id)
    {
        $data = Blog::findOrFail($id);

        $this->seo(title: "{$data->title} — Admin");

        $this->breadcrumbs([['title' => 'Blog', 'href' => route('admin.blog.index')], ['title' => 'Detail']]);

        return $this->render('blog/admin/show', compact('data'));
    }

    public function edit($id)
    {
        $data = Blog::findOrFail($id);

        $this->seo(title: 'Edit Blog — Admin');

        $this->breadcrumbs([['title' => 'Blog', 'href' => route('admin.blog.index')], ['title' => 'Edit']]);

        return $this->render('blog/admin/edit', compact('data'));
    }

    public function update(BlogRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = Blog::findOrFail($id);

        $data->title = $request->title;
        // Slug is intentionally never updated after creation to preserve SEO URLs.
        $data->author = $request->author;
        $data->category = $request->category;
        $data->short_description = $request->short_description;
        $data->long_description1 = $request->long_description1;
        $data->long_description2 = $request->long_description2;
        $data->long_description3 = $request->long_description3;
        $data->highlighted_text1 = $request->highlighted_text1;
        $data->highlighted_text2 = $request->highlighted_text2;
        $data->ad_url = $request->ad_url;
        $data->tags = $request->tags;
        $data->is_active = $request->is_active;
        $data->sort_order = $request->sort_order ?? $data->sort_order;
        $data->update();

        if ($request->hasFile('display_img')) {
            $data->clearMediaCollection('display_img');
            $data->addMediaFromRequest('display_img')
                ->toMediaCollection('display_img');
        }

        if ($request->hasFile('ad_img')) {
            $data->clearMediaCollection('ad_img');
            $data->addMediaFromRequest('ad_img')
                ->toMediaCollection('ad_img');
        }

        return $this->respond('admin.blog.index', 'Blog updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog): RedirectResponse|JsonResponse
    {
        $blog->delete();

        return $this->respond('admin.blog.index', 'Blog deleted successfully');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:blogs,id',
        ]);

        foreach ($request->ids as $position => $id) {
            Blog::where('id', $id)->update(['sort_order' => $position]);
        }

        return $this->respond('back', 'Order updated successfully');
    }

    /**
     * Generate a unique slug for blogs.
     */
    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $slug = Str::slug($slug);
        $slug = $slug !== '' ? $slug : Str::random(8);

        $query = Blog::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if (! $query->exists()) {
            return $slug;
        }

        for ($i = 2; $i <= 1000; $i++) {
            $candidate = "{$slug}-{$i}";
            $q = Blog::where('slug', $candidate);
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
            if (! $q->exists()) {
                return $candidate;
            }
        }

        return $slug.'-'.Str::random(6);
    }
}
