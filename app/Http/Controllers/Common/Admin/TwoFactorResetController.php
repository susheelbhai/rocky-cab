<?php

namespace App\Http\Controllers\Common\Admin;

use App\Http\Controllers\Controller;
use App\Support\TwoFactorAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TwoFactorResetController extends Controller
{
    public function __invoke(Request $request, string $role, int $id): RedirectResponse|JsonResponse
    {
        abort_unless(in_array($role, TwoFactorAuth::roles(), true), 404);
        abort_unless(TwoFactorAuth::enabledFor($role), 404);

        $class = TwoFactorAuth::modelClass($role);

        abort_unless(is_string($class) && class_exists($class), 404);

        if ($role === 'admin') {
            abort_unless((bool) $request->user('admin')?->hasRole('Super Admin'), 403);
        }

        $user = app($class)::query()->findOrFail($id);

        abort_unless(
            method_exists($user, 'hasEnabledTwoFactorAuthentication')
                && $user->hasEnabledTwoFactorAuthentication(),
            422,
            'Two-factor authentication is not enabled for this account.'
        );

        TwoFactorAuth::reset($user);

        return $this->respond(
            'back',
            'Two-factor authentication has been reset. They can sign in with their password and set it up again.'
        );
    }
}
