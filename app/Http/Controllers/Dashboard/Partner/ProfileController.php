<?php

namespace App\Http\Controllers\Dashboard\Partner;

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
     * Get partner profile.
     */
    public function edit(Request $request)
    {
        $data = $request->user('partner');
        $status = $this->sessionStatus($request);
        $pendingContactChanges = app(ContactChangeOtpService::class)->pending('partner', (int) $data->id);

        $this->seo(title: 'My Profile — Partner');

        return $this->render('dashboard/partner/profile', compact('data', 'status', 'pendingContactChanges'));
    }

    /**
     * Update partner profile.
     *
     * Name and profile picture are saved immediately. Email/phone changes are
     * deferred until confirmed via OTP (confirmContactChangeRequest).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $partner = $request->user('partner');
        $validated = $request->validated();

        $partner->name = $validated['name'];

        $pending = $this->applyContactChange($partner, 'partner', $validated);

        $partner->save();

        if ($request->hasFile('profile_pic')) {
            $partner->clearMediaCollection('profile_pic');
            $partner->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
        }

        return $this->respond(
            'partner.profile.edit',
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
            $request->user('partner'),
            'partner',
            $data['field'],
            $data['code'],
            'partner.profile.edit',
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

        return $this->cancelContactChange($request->user('partner'), 'partner', $data['field'], 'partner.profile.edit');
    }

    /**
     * Re-send the OTP for a pending email/phone change.
     */
    public function resendContactChangeRequest(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'field' => ['required', 'in:email,phone'],
        ]);

        return $this->resendContactChange($request->user('partner'), 'partner', $data['field'], 'partner.profile.edit');
    }
}
