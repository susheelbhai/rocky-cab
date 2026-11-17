<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Models\Webpages\ImportantLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImportantLinkController extends Controller
{
    public function index()
    {
        $data = ImportantLink::all();

        $this->seo(title: 'Important Links — Admin');

        $this->breadcrumbs([['title' => 'Important Link']]);

        return $this->render('webpages/admin/important_links/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Important Link — Admin');

        $this->breadcrumbs([['title' => 'Important Link', 'href' => route('admin.important_links.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/important_links/create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'name' => 'required',
            'href' => 'required',
        ]);
        $important_links = new ImportantLink;
        $important_links->name = $request->name;
        $important_links->href = $request->href;
        $important_links->is_active = 1;
        $important_links->save();

        return $this->respond('admin.important_links.index', 'New important link created successfully');
    }

    public function show($id)
    {
        $data = ImportantLink::findOrFail($id);

        $this->seo(title: 'Important Link Detail — Admin');

        $this->breadcrumbs([['title' => 'Important Link', 'href' => route('admin.important_links.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/important_links/show', compact('data'));
    }

    public function edit($id)
    {
        $data = ImportantLink::findOrFail($id);

        $this->seo(title: 'Edit Important Link — Admin');

        $this->breadcrumbs([['title' => 'Important Link', 'href' => route('admin.important_links.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/important_links/edit', compact('data'));
    }

    public function update(Request $request, $id): RedirectResponse|JsonResponse
    {
        $request->validate([
            'name' => 'required',
            'href' => 'required',
            'is_active' => 'required|in:0,1',
        ]);
        $important_links = ImportantLink::findOrFail($id);
        $important_links->name = $request->name;
        $important_links->href = $request->href;
        $important_links->is_active = $request->is_active;

        $important_links->update();

        return $this->respond('admin.important_links.index', 'Important link updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        ImportantLink::findOrFail($id)->delete();

        return $this->respond('admin.important_links.index', 'Important link deleted successfully');
    }
}
