<?php

namespace App\Http\Controllers\Dashboard\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProfileUpdateRequest;
use App\Services\Auth\ContactChangeOtpService;
use App\Support\EmailVerification;
use App\Traits\HandlesContactChange;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    use HandlesContactChange;

    /**
     * View the authenticated user's profile.
     */
    public function show(Request $request)
    {
        $this->seo(title: 'My Profile');
        $this->breadcrumbs([
            ['title' => 'Profile', 'href' => route('profile.show')],
        ]);

        return $this->render('dashboard/user/profile/index', $this->profilePageProps($request));
    }

    /**
     * Edit the authenticated user's profile.
     */
    public function edit(Request $request)
    {
        $this->seo(title: 'Edit Profile');
        $this->breadcrumbs([
            ['title' => 'Profile', 'href' => route('profile.show')],
            ['title' => 'Edit'],
        ]);

        return $this->render('dashboard/user/profile/edit/index', $this->profilePageProps($request));
    }

    /**
     * Update user profile.
     *
     * Name and profile picture are saved immediately. Email/phone changes are
     * deferred until confirmed via OTP (confirmContactChangeRequest).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->name = $validated['name'];

        $pending = $this->applyContactChange($user, 'user', $validated);

        $user->save();

        if ($request->hasFile('profile_pic')) {
            $user->clearMediaCollection('profile_pic');
            $user->addMediaFromRequest('profile_pic')
                ->toMediaCollection('profile_pic');
            $user->unsetRelation('media');
        }

        return $this->respond(
            'profile.show',
            $this->contactChangePendingMessage($pending, 'profile-updated'),
            ['pending_contact_changes' => $pending],
            200,
            'status',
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
            $request->user(),
            'user',
            $data['field'],
            $data['code'],
            'profile.show',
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

        return $this->cancelContactChange($request->user(), 'user', $data['field'], 'profile.show');
    }

    /**
     * Re-send the OTP for a pending email/phone change.
     */
    public function resendContactChangeRequest(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'field' => ['required', 'in:email,phone'],
        ]);

        return $this->resendContactChange($request->user(), 'user', $data['field'], 'profile.show');
    }

    /**
     * Delete user account.
     */
    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->respond('url:/', '');
    }

    /**
     * @return array{user: mixed, pendingContactChanges: array<string, mixed>, mustVerifyEmail: bool}
     */
    private function profilePageProps(Request $request): array
    {
        $user = $request->user();

        return [
            'user' => $user,
            'pendingContactChanges' => app(ContactChangeOtpService::class)->pending('user', (int) $user->id),
            'mustVerifyEmail' => EmailVerification::enabledForUser($user),
        ];
    }
}
