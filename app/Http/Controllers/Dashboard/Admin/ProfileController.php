<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProfileUpdateRequest;
use App\Services\Auth\ContactChangeOtpService;
use App\Traits\HandlesContactChange;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    use HandlesContactChange;

    /**
     * Get admin profile.
     */
    public function edit(Request $request)
    {
        $data = $request->user('admin');
        $status = $this->sessionStatus($request);
        $pendingContactChanges = app(ContactChangeOtpService::class)->pending('admin', (int) $data->id);

        $this->seo(title: 'My Profile — Admin');

        $this->breadcrumbs([['title' => 'Profile settings']]);

        return $this->render('dashboard/admin/profile', compact('data', 'status', 'pendingContactChanges'));
    }

    /**
     * Update admin profile.
     *
     * Name and profile picture are saved immediately. Email/phone changes are
     * deferred until confirmed via OTP (confirmContactChangeRequest).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $admin = $request->user('admin');
        $validated = $request->validated();

        $admin->name = $validated['name'];

        $pending = $this->applyContactChange($admin, 'admin', $validated);

        $admin->save();

        if ($request->hasFile('profile_pic')) {
            $admin->clearMediaCollection('profile_pic');
            $admin->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        return $this->respond(
            'admin.profile.edit',
            $this->contactChangePendingMessage($pending, 'profile-updated'),
            ['pending_contact_changes' => $pending],
        );
    }

    /**
     * Confirm a pending email/phone change with the OTP sent to the new value.
     */
    public function confirmContactChangeRequest(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'field' => ['required', 'in:email,phone'],
            'code' => ['required', 'string'],
        ]);

        return $this->confirmContactChange(
            $request->user('admin'),
            'admin',
            $data['field'],
            $data['code'],
            'admin.profile.edit',
        );
    }

    /**
     * Discard a pending email/phone change so a mistyped value can be re-entered.
     */
    public function cancelContactChangeRequest(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'field' => ['required', 'in:email,phone'],
        ]);

        return $this->cancelContactChange($request->user('admin'), 'admin', $data['field'], 'admin.profile.edit');
    }

    /**
     * Re-send the OTP for a pending email/phone change.
     */
    public function resendContactChangeRequest(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'field' => ['required', 'in:email,phone'],
        ]);

        return $this->resendContactChange($request->user('admin'), 'admin', $data['field'], 'admin.profile.edit');
    }
}
