<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\PortfolioRequest;
use App\Models\Webpages\Portfolio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = Portfolio::with('media')->when($search, function ($query, string $search): void {
            $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('url', 'like', "%{$escaped}%");
            });
        })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $this->seo(title: 'Portfolio — Admin');

        $this->breadcrumbs([['title' => 'Portfolio']]);

        return $this->render('webpages/admin/portfolio/index', [
            'data' => $data,
            'filters' => ['search' => $search],
        ]);
    }

    public function create()
    {
        $this->seo(title: 'Create Portfolio — Admin');

        $this->breadcrumbs([['title' => 'Portfolio', 'href' => route('admin.portfolio.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/portfolio/create');
    }

    public function store(PortfolioRequest $request): RedirectResponse|JsonResponse
    {
        $portfolio = new Portfolio;
        $portfolio->name = $request->name;
        $portfolio->url = $request->url;
        $portfolio->is_active = $request->is_active;
        $portfolio->save();

        if ($request->hasFile('logo')) {
            $portfolio->addMediaFromRequest('logo')
                ->toMediaCollection('logo');
        }

        return $this->respond('admin.portfolio.index', 'New portfolio created successfully');
    }

    public function show($id)
    {
        $data = Portfolio::findOrFail($id);

        $this->seo(title: "{$data->name} — Admin");

        $this->breadcrumbs([['title' => 'Portfolio', 'href' => route('admin.portfolio.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/portfolio/show', compact('data'));
    }

    public function edit($id)
    {
        $data = Portfolio::findOrFail($id);

        $this->seo(title: 'Edit Portfolio — Admin');

        $this->breadcrumbs([['title' => 'Portfolio', 'href' => route('admin.portfolio.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/portfolio/edit', compact('data'));
    }

    public function update(PortfolioRequest $request, $id): RedirectResponse|JsonResponse
    {
        $portfolio = Portfolio::findOrFail($id);

        $portfolio->name = $request->name;
        $portfolio->url = $request->url;
        $portfolio->is_active = $request->is_active;
        $portfolio->update();

        if ($request->hasFile('logo')) {
            $portfolio->clearMediaCollection('logo');
            $portfolio->addMediaFromRequest('logo')
                ->toMediaCollection('logo');
        }

        return $this->respond('admin.portfolio.index', 'Portfolio updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->clearMediaCollection('logo');
        $portfolio->delete();

        return $this->respond('admin.portfolio.index', 'Portfolio deleted successfully');
    }
}
