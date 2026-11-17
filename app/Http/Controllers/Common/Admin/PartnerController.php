<?php

namespace App\Http\Controllers\Common\Admin;

use App\Events\Auth\PartnerCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Common\PartnerRequest;
use App\Models\Auth\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// No unused imports found, but removing all multiline comments

class PartnerController extends Controller
{
    public function index()
    {
        $data = Partner::latest('id')->paginate(15)->through(function ($partner) {
            return [
                'id' => $partner->id,
                'name' => $partner->name,
                'email' => $partner->email,
                'phone' => $partner->phone,
                'profile_pic' => $partner->profile_pic,
                'profile_pic_thumb' => $partner->getFirstMediaUrl('profile_pic', 'thumb'),
            ];
        });

        $this->seo(title: 'Partners — Admin');

        $this->breadcrumbs([['title' => 'Partner']]);

        return $this->render('common/admin/partner/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Partner — Admin');

        $this->breadcrumbs([['title' => 'Partner', 'href' => route('admin.partner.index')], ['title' => 'Create']]);

        return $this->render('common/admin/partner/create');
    }

    public function store(PartnerRequest $request): RedirectResponse|JsonResponse
    {
        $data = new Partner;
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->password = Hash::make(Str::random(16));
        $data->save();

        if ($request->hasFile('profile_pic')) {
            $data->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        PartnerCreated::dispatch($data);

        return $this->respond('admin.partner.index', 'new partner created successfully');
    }

    public function show($id)
    {
        $data = Partner::findOrFail($id);

        $this->seo(title: "{$data->name} — Admin");

        $this->breadcrumbs([['title' => 'Partner', 'href' => route('admin.partner.index')], ['title' => 'Detail']]);

        return $this->render('common/admin/partner/show', compact('data'));
    }

    public function edit($id)
    {
        $data = Partner::findOrFail($id);

        $this->seo(title: 'Edit Partner — Admin');

        $this->breadcrumbs([['title' => 'Partner', 'href' => route('admin.partner.index')], ['title' => 'Detail', 'href' => route('admin.partner.show', $data->id)], ['title' => 'Edit']]);

        return $this->render('common/admin/partner/edit', compact('data'));
    }

    public function update(PartnerRequest $request, $id): RedirectResponse|JsonResponse
    {
        $data = Partner::findOrFail($id);
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->save();

        if ($request->hasFile('profile_pic')) {
            $data->clearMediaCollection('profile_pic');
            $data->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        return $this->respond('admin.partner.show', 'Partner updated successfully', [], 200, '', $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): RedirectResponse|JsonResponse
    {
        \App\Models\Auth\Partner::findOrFail($id)->delete();

        return $this->respond('admin.partner.index', 'Partner deleted successfully');
    }
}
