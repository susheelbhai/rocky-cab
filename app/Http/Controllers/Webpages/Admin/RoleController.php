<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\RoleRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Removed unused Inertia import

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();

        $this->seo(title: 'Roles — Admin');

        $this->breadcrumbs([['title' => 'Role']]);

        return $this->render('webpages/admin/role/index', [
            'data' => $roles,
        ]);
    }

    public function create()
    {
        $this->seo(title: 'Create Role — Admin');

        $this->breadcrumbs([['title' => 'Role', 'href' => route('admin.role.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/role/create', [
            'permissions' => Permission::select('id', 'name as title')->get(),
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse|JsonResponse
    {
        $role = Role::create(['name' => $request['name']]);
        $role->syncPermissions($request['permissions']);

        return $this->respond('admin.role.index', 'New role created successfully');
    }

    public function show(string $id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        $this->seo(title: 'Role Detail — Admin');

        $this->breadcrumbs([['title' => 'Role', 'href' => route('admin.role.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/role/show', [
            'data' => $role,
        ]);
    }

    public function edit(string $id)
    {
        $roles = Role::whereId($id)->with('permissions')->first();
        $permissions = Permission::select('id', 'name as title')->get();

        $this->seo(title: 'Edit Role — Admin');

        $this->breadcrumbs([['title' => 'Role', 'href' => route('admin.role.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/role/edit', [
            'permissions' => $permissions,
            'data' => $roles,
        ]);
    }

    public function update(RoleRequest $request, string $id): RedirectResponse|JsonResponse
    {
        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);

        $permissionIds = collect($request->permissions)
            ->filter()
            ->map(fn ($v) => (int) $v)
            ->all();

        $role->syncPermissions($permissionIds);

        return $this->respond('admin.role.index', 'Role updated successfully');
    }

    public function destroy(string $id): RedirectResponse|JsonResponse
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return $this->respond('admin.role.index', 'Role deleted successfully');
    }
}
