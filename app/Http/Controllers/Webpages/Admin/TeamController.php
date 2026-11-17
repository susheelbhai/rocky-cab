<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\TeamRequest;
use App\Models\Webpages\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = Team::with('media')->when($search, function ($query, string $search): void {
            $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $search);
            $query->where(function ($q) use ($escaped): void {
                $q->where('name', 'like', "%{$escaped}%")
                    ->orWhere('designation', 'like', "%{$escaped}%");
            });
        })
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(function ($team) {
                return [
                    'id' => $team->id,
                    'name' => $team->name,
                    'designation' => $team->designation,
                    'organisation' => $team->organisation ?? '',
                    'message' => $team->message ?? '',
                    'is_active' => $team->is_active,
                    'image' => $team->image,
                    'image_thumb' => $team->getFirstMediaUrl('image', 'thumb'),
                ];
            });

        $this->seo(title: 'Team — Admin');

        $this->breadcrumbs([['title' => 'Team']]);

        return $this->render('webpages/admin/team/index', [
            'data' => $data,
            'filters' => ['search' => $search],
        ]);
    }

    public function create()
    {
        $this->seo(title: 'Create Team Member — Admin');

        $this->breadcrumbs([['title' => 'Team', 'href' => route('admin.team.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/team/create');
    }

    public function store(TeamRequest $request): RedirectResponse|JsonResponse
    {
        $team = new Team;

        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->is_active = $request->is_active;
        $team->save();

        if ($request->hasFile('image')) {
            $team->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }

        return $this->respond('admin.team.index', 'New team member created successfully');
    }

    public function show($id)
    {
        $data = Team::findOrFail($id);

        $this->seo(title: "{$data->name} — Admin");

        $this->breadcrumbs([['title' => 'Team', 'href' => route('admin.team.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/team/show', compact('data'));
    }

    public function edit($id)
    {
        $data = Team::findOrFail($id);

        $this->seo(title: 'Edit Team Member — Admin');

        $this->breadcrumbs([['title' => 'Team', 'href' => route('admin.team.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/team/edit', compact('data'));
    }

    public function update(TeamRequest $request, $id): RedirectResponse|JsonResponse
    {
        $team = Team::findOrFail($id);

        $team->name = $request->name;
        $team->designation = $request->designation;
        $team->is_active = $request->is_active;
        $team->update();

        if ($request->hasFile('image')) {
            $team->clearMediaCollection('image');
            $team->addMediaFromRequest('image')
                ->toMediaCollection('image');
        }

        return $this->respond('admin.team.index', 'Team member updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        $team = Team::findOrFail($id);
        $team->clearMediaCollection('image');
        $team->delete();

        return $this->respond('admin.team.index', 'Team member deleted successfully');
    }
}
