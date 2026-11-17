<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ConfirmTwoFactorCodeRequest;
use App\Http\Requests\Dashboard\TwoFactorAuthenticationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Inertia\Response;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Laravel\Fortify\Fortify;

class TwoFactorAuthenticationController extends Controller
{
    public function show(TwoFactorAuthenticationRequest $request): Response|View|JsonResponse
    {
        $user = $this->actor($request);
        $role = $this->role($request);
        $twoFactorEnabled = $user->hasEnabledTwoFactorAuthentication();
        $pendingSetup = ! $twoFactorEnabled && filled($user->two_factor_secret);

        $this->breadcrumbs([
            ['title' => 'Two-factor authentication'],
        ]);

        return $this->render("dashboard/{$role}/settings/two-factor", [
            'twoFactorEnabled' => $twoFactorEnabled,
            'requiresConfirmation' => Fortify::confirmsTwoFactorAuthentication(),
            'pendingSetup' => $pendingSetup,
            'qrCodeSvg' => $pendingSetup ? $user->twoFactorQrCodeSvg() : null,
            'manualSetupKey' => $pendingSetup
                ? Fortify::currentEncrypter()->decrypt($user->two_factor_secret)
                : null,
            'recoveryCodes' => $twoFactorEnabled ? $user->recoveryCodes() : [],
            'urls' => $this->actionUrls($role),
        ]);
    }

    public function store(TwoFactorAuthenticationRequest $request, EnableTwoFactorAuthentication $enable): RedirectResponse|JsonResponse
    {
        $enable($this->actor($request), $request->boolean('force'));

        if (! Fortify::confirmsTwoFactorAuthentication()) {
            return $this->respond('back', 'Two-factor authentication enabled.');
        }

        return $this->respond(
            'back',
            'Scan the QR code and confirm a code to finish enabling two-factor authentication.',
            [],
            200,
            'info',
        );
    }

    public function confirm(ConfirmTwoFactorCodeRequest $request, ConfirmTwoFactorAuthentication $confirm): RedirectResponse|JsonResponse
    {
        $confirm($this->actor($request), $request->string('code')->toString());

        return $this->respond('back', 'Two-factor authentication enabled.');
    }

    public function destroy(TwoFactorAuthenticationRequest $request, DisableTwoFactorAuthentication $disable): RedirectResponse|JsonResponse
    {
        $disable($this->actor($request));

        return $this->respond('back', 'Two-factor authentication disabled.');
    }

    public function qrCode(TwoFactorAuthenticationRequest $request): JsonResponse
    {
        $user = $this->actor($request);

        if (is_null($user->two_factor_secret)) {
            return response()->json([]);
        }

        return response()->json([
            'svg' => $user->twoFactorQrCodeSvg(),
            'url' => $user->twoFactorQrCodeUrl(),
        ]);
    }

    public function secretKey(TwoFactorAuthenticationRequest $request): JsonResponse
    {
        $user = $this->actor($request);

        abort_unless($user->two_factor_secret, 404);

        return response()->json([
            'secretKey' => Fortify::currentEncrypter()->decrypt($user->two_factor_secret),
        ]);
    }

    public function recoveryCodes(TwoFactorAuthenticationRequest $request): JsonResponse
    {
        $user = $this->actor($request);

        if (! $user->two_factor_secret || ! $user->two_factor_recovery_codes) {
            return response()->json([]);
        }

        return response()->json($user->recoveryCodes());
    }

    public function regenerateRecoveryCodes(TwoFactorAuthenticationRequest $request, GenerateNewRecoveryCodes $generate): RedirectResponse|JsonResponse
    {
        $generate($this->actor($request));

        return $this->respond('back', 'Recovery codes regenerated.');
    }

    private function actor(Request $request): object
    {
        $guard = (string) $request->route('two_factor_guard', '');
        $user = $guard !== '' ? $request->user($guard) : $request->user();

        abort_unless($user, 401);

        return $user;
    }

    private function role(Request $request): string
    {
        return (string) $request->route('two_factor_role', 'user');
    }

    /**
     * @return array<string, string>
     */
    private function actionUrls(string $role): array
    {
        $isApi = request()->attributes->get('render_type') === 'json';
        $prefix = $isApi
            ? ($role === 'user' ? 'api' : "api.{$role}")
            : ($role === 'user' ? '' : $role);

        $name = fn (string $action): string => $prefix === ''
            ? "two-factor.{$action}"
            : "{$prefix}.two-factor.{$action}";

        return [
            'enable' => route($name('enable')),
            'confirm' => route($name('confirm')),
            'disable' => route($name('disable')),
            'qrCode' => route($name('qr-code')),
            'secretKey' => route($name('secret-key')),
            'recoveryCodes' => route($name('recovery-codes')),
            'regenerateRecoveryCodes' => route($name('regenerate-recovery-codes')),
        ];
    }
}
