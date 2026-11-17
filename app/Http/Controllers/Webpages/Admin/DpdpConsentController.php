<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\UpdateDpdpConsentRequest;
use App\Models\Webpages\PageDpdp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;

class DpdpConsentController extends Controller
{
    public function edit()
    {
        $data = PageDpdp::query()->firstOrCreate(['id' => 1], PageDpdp::defaults());

        $this->seo(title: 'DPDP Consent — Admin');

        $this->breadcrumbs([['title' => 'DPDP Consent']]);

        return $this->render('webpages/admin/edit_pages/dpdp', compact('data'));
    }

    public function update(UpdateDpdpConsentRequest $request): RedirectResponse|JsonResponse
    {
        $data = PageDpdp::query()->firstOrCreate(['id' => 1], PageDpdp::defaults());
        $validated = $request->validated();

        $data->is_active = $request->boolean('is_active');
        $data->title = $validated['title'];
        $data->description = $validated['description'];
        $data->data_fiduciary_name = $validated['data_fiduciary_name'];
        $data->grievance_email = $validated['grievance_email'] ?? null;
        $data->accept_label = $validated['accept_label'];
        $data->reject_label = $validated['reject_label'];
        $data->manage_label = $validated['manage_label'];
        $data->save_label = $validated['save_label'];
        $data->privacy_url = $validated['privacy_url'] ?? '/privacy';
        $data->cookie_expiry_days = (int) $validated['cookie_expiry_days'];
        $data->purposes = collect($validated['purposes'])
            ->values()
            ->map(fn (array $purpose, int $index): array => [
                'key' => $purpose['key'],
                'title' => $purpose['title'],
                'description' => $purpose['description'],
                'required' => $request->boolean("purposes.{$index}.required"),
            ])
            ->all();
        $data->save();

        Cache::forget('shared_dpdp_consent');

        return $this->respond('back', 'DPDP consent updated successfully');
    }
}
