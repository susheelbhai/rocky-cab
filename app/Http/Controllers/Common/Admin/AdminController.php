<?php

namespace App\Http\Controllers\Common\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\AdminRequest;
use App\Models\Auth\Admin;
use App\Models\Common\State;
use App\Support\InputSelectSource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Admin::where('id', '!=', 1)->paginate(15)->through(function ($admin) {
            return [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'phone' => $admin->phone,
                'profile_pic' => $admin->profile_pic,
                'profile_pic_thumb' => $admin->getFirstMediaUrl('profile_pic', 'thumb'),
            ];
        });

        $this->seo(title: 'Admins — Admin');

        $this->breadcrumbs([['title' => 'Admin']]);

        return $this->render('common/admin/admin/index', [
            'data' => $data,
        ]);
    }

    public function create()
    {
        $roles = Role::select('id', 'name as title')->get();
        $permissions = Permission::select('id', 'name as title')->get();
        $states = $this->stateSelectSource();

        $this->seo(title: 'Create Admin — Admin');

        $this->breadcrumbs([['title' => 'Admin', 'href' => route('admin.admin.index')], ['title' => 'Create']]);

        return $this->render('common/admin/admin/create', compact('roles', 'permissions', 'states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request): RedirectResponse|JsonResponse
    {
        $admin = new Admin;
        $admin->name = $request->name;
        $admin->dob = $request->dob;
        $admin->address = $request->address;
        $admin->city = $request->city;
        $admin->state_id = $request->state_id;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        // password = phone
        $admin->password = Hash::make($request->phone);
        $admin->save();

        if ($request->hasFile('profile_pic')) {
            $admin->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        // ✅ Assign roles by ID (coming from multicheckbox)
        if ($request->filled('roles')) {
            // roles[] will be like ["1", "3", "5"]
            $roleIds = collect($request->roles)
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $roles = Role::whereIn('id', $roleIds)->get();
            $admin->syncRoles($roles);
        }

        // ✅ Assign permissions by ID
        if ($request->filled('permissions')) {
            $permissionIds = collect($request->permissions)
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $permissions = Permission::whereIn('id', $permissionIds)->get();
            $admin->syncPermissions($permissions);
        }

        return $this->respond('admin.admin.index', 'new admin created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $data = Admin::with('state')->whereId($id)->where('id', '!=', 1)->firstOrFail();
        $data->getAllPermissions();

        $this->seo(title: "{$data->name} — Admin");

        $this->breadcrumbs([['title' => 'Admin', 'href' => route('admin.admin.index')], ['title' => 'Detail']]);

        return $this->render('common/admin/admin/show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $data = Admin::whereId($id)->where('id', '!=', 1)->firstOrFail();
        $data->getRoleNames();
        $data->getAllPermissions();
        $roles = Role::select('id', 'name as title')->get();
        $permissions = Permission::select('id', 'name as title')->get();
        $selectedState = $data->state_id
            ? State::query()->select(['id', 'name'])->find($data->state_id)
            : null;
        $states = $this->stateSelectSource(
            value: $selectedState ? (string) $selectedState->id : '',
            selectedOption: $selectedState ? [
                'label' => $selectedState->name,
                'value' => (string) $selectedState->id,
            ] : null,
        );

        $this->seo(title: 'Edit Admin — Admin');

        $this->breadcrumbs([['title' => 'Admin', 'href' => route('admin.admin.index')], ['title' => 'Detail', 'href' => route('admin.admin.show', $data->id)], ['title' => 'Edit']]);

        return $this->render('common/admin/admin/edit', compact('data', 'roles', 'permissions', 'states'));
    }

    public function update(AdminRequest $request, $id): RedirectResponse|JsonResponse
    {

        $admin = Admin::findOrFail($id);

        // --------------------------
        // 🔹 UPDATE BASIC FIELDS
        // --------------------------
        $admin->name = $request->name;
        $admin->dob = $request->dob;
        $admin->address = $request->address;
        $admin->city = $request->city;
        $admin->state_id = $request->state_id;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->save();

        if ($request->hasFile('profile_pic')) {
            $admin->clearMediaCollection('profile_pic');
            $admin->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        // --------------------------
        // 🔹 UPDATE ROLES
        // front-end sends array of IDs: roles[] = 1,2,3
        // --------------------------
        if ($request->filled('roles')) {
            $roleIds = collect($request->roles)
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $admin->syncRoles($roleIds);
        } else {
            // If no roles checked, remove all roles
            $admin->syncRoles([]);
        }

        // --------------------------
        // 🔹 UPDATE PERMISSIONS
        // front-end sends array of IDs: permissions[] = 5,6
        // --------------------------
        if ($request->filled('permissions')) {
            $permissionIds = collect($request->permissions)
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $admin->syncPermissions($permissionIds);
        } else {
            // Optional: remove all permissions if none selected
            $admin->syncPermissions([]);
        }

        return $this->respond('admin.admin.index', 'Admin updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse|JsonResponse
    {
        $admin = Admin::where('id', '!=', 1)->findOrFail($id);
        $admin->delete();

        return $this->respond('admin.admin.index', 'Admin deleted successfully');
    }

    /**
     * @param  array{label: string, value: string}|null  $selectedOption
     * @return array<string, mixed>
     */
    private function stateSelectSource(string $value = '', ?array $selectedOption = null): array
    {
        return InputSelectSource::make(
            useAsync: InputSelectSource::exceedsThreshold(State::query()),
            options: fn () => State::query()
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (State $state) => [
                    'label' => $state->name,
                    'value' => (string) $state->id,
                ])
                ->values(),
            searchUrl: InputSelectSource::searchUrl('admin.async-search.state'),
            value: $value,
            selectedOption: $selectedOption,
        );
    }
}
