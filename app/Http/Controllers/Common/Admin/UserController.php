<?php

namespace App\Http\Controllers\Common\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\UserRequest;
use App\Models\Auth\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $data = User::latest()->paginate(15)->through(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'profile_pic' => $user->profile_pic,
                'profile_pic_thumb' => $user->getFirstMediaUrl('profile_pic', 'thumb'),
            ];
        });

        $this->seo(title: 'Users — Admin');

        $this->breadcrumbs([['title' => 'User']]);

        return $this->render('common/admin/user/index', [
            'data' => $data,
        ]);
    }

    public function create()
    {
        $this->seo(title: 'Create User — Admin');

        $this->breadcrumbs([['title' => 'User', 'href' => route('admin.user.index')], ['title' => 'Create']]);

        return $this->render('common/admin/user/create');
    }

    public function store(UserRequest $request): RedirectResponse|JsonResponse
    {
        $data = new User;
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->password = Hash::make(Str::random(16));
        $data->save();

        if ($request->hasFile('profile_pic')) {
            $data->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        return $this->respond('admin.user.index', 'new user created successfully');
    }

    public function show($id)
    {
        $data = User::findOrFail($id);

        $this->seo(title: "{$data->name} — Admin");

        $this->breadcrumbs([['title' => 'User', 'href' => route('admin.user.index')], ['title' => 'Detail']]);

        return $this->render('common/admin/user/show', [
            'data' => $data,
        ]);
    }

    public function edit($id)
    {
        $this->seo(title: 'Edit User — Admin');

        $this->breadcrumbs([['title' => 'User', 'href' => route('admin.user.index')], ['title' => 'Detail', 'href' => route('admin.user.show', $id)], ['title' => 'Edit']]);

        return $this->render('common/admin/user/edit', [
            'data' => User::findOrFail($id),
        ]);
    }

    public function update(UserRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = User::findOrFail($id);
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->save();

        if ($request->hasFile('profile_pic')) {
            $data->clearMediaCollection('profile_pic');
            $data->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        return $this->respond('admin.user.show', 'User updated successfully', [], 200, '', $id);
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        User::findOrFail($id)->delete();

        return $this->respond('admin.user.index', 'User deleted successfully');
    }
}
