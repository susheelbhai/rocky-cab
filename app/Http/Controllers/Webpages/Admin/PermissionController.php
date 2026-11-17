<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with('roles')->get();

        $this->seo(title: 'Permissions — Admin');

        $this->breadcrumbs([['title' => 'Permission']]);

        return $this->render('webpages/admin/permission/index', [
            'data' => $permissions,
        ]);
    }

    public function create()
    {
        $this->seo(title: 'Create Permission — Admin');

        $this->breadcrumbs([['title' => 'Permission', 'href' => route('admin.permission.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/permission/create', [
            'roles' => Role::select('id', 'name as title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
        ]);
        $permission = Permission::create(['name' => $request['name']]);

        if ($request->filled('roles')) {
            $roleIds = collect($request['roles'])
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $permission->syncRoles($roleIds);
        }

        return $this->respond('admin.permission.index', 'New permission created successfully');
    }

    public function edit(string $id)
    {
        $roles = Role::select('id', 'name as title')->get();
        $permissions = Permission::whereId($id)->with('roles')->first();

        $this->seo(title: 'Edit Permission — Admin');

        $this->breadcrumbs([['title' => 'Permission', 'href' => route('admin.permission.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/permission/edit', [
            'data' => $permissions,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $request->validate([
            'name' => 'required|unique:permissions,name,'.$id,
            'roles' => 'required|array',
        ]);

        $permission = Permission::findOrFail($id);
        $permission->update(['name' => $request->name]);

        // roles[] will be ["1", "2", "3"] → cast to int
        $roleIds = collect($request->roles)
            ->filter()
            ->map(fn ($v) => (int) $v)
            ->all();

        $permission->syncRoles($roleIds);

        return $this->respond('admin.permission.index', 'Permission updated successfully');
    }

    public function destroy(string $id): RedirectResponse|JsonResponse
    {
        Permission::findOrFail($id)->delete();

        return $this->respond('admin.permission.index', 'Permission deleted successfully');
    }
}
