<?php

namespace App\Http\Middleware;

use App\Support\EmailVerification;
use App\Support\Subfeatures;
use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $renderType = (string) config('app.render_type', 'blade');

        if ($renderType !== 'inertia') {
            return [
                ...parent::share($request),
                'appData' => [
                    'debug' => config('app.debug'),
                    'name' => config('app.name'),
                    'favicon' => config('app.favicon'),
                    'dark_logo' => config('app.dark_logo'),
                    'light_logo' => config('app.light_logo'),
                    'square_dark_logo' => config('app.square_dark_logo'),
                    'square_light_logo' => config('app.square_light_logo'),
                ],
                'headerVersion' => config('versionSwitcher.theme.header', 'regular'),
                'topHeaderVersion' => config('versionSwitcher.theme.top_header', ''),
                'appointmentVersion' => config('versionSwitcher.theme.appointment', ''),
                'dpdpConsentVersion' => config('versionSwitcher.theme.dpdp_consent', ''),
                'footerVersion' => config('versionSwitcher.theme.footer', ''),
                'ctaBarVersion' => config('versionSwitcher.theme.cta_bar', ''),
                'scrollToTop' => config('versionSwitcher.theme.scroll_to_top', ''),
                'googleMapEnabled' => (bool) config('versionSwitcher.theme.google_map', false),
            ];
        }

        $quoteParts = str(Inspiring::quotes()->random())->explode('-');
        $message = $quoteParts->first() ?? '';
        $author = $quoteParts->get(1, '');

        return [
            ...parent::share($request),
            'appData' => [
                'debug' => config('app.debug'),
                'name' => config('app.name'),
                'favicon' => config('app.favicon'),
                'dark_logo' => config('app.dark_logo'),
                'light_logo' => config('app.light_logo'),
                'square_dark_logo' => config('app.square_dark_logo'),
                'square_light_logo' => config('app.square_light_logo'),
                'email_user' => str_contains((string) config('app.email'), '@')
                    ? (string) strstr((string) config('app.email'), '@', true)
                    : '',
                'email_domain' => str_contains((string) config('app.email'), '@')
                    ? substr((string) strstr((string) config('app.email'), '@'), 1)
                    : '',
                'phone' => config('app.phone'),
                'phone2' => config('app.phone2'),
                'whatsapp' => config('app.whatsapp'),
                'facebook' => config('app.facebook'),
                'twitter' => config('app.twitter'),
                'instagram' => config('app.instagram'),
                'linkedin' => config('app.linkedin'),
                'youtube' => config('app.youtube'),
                'apiUrl' => config('app.url'),
                'address' => config('app.address'),
                'address_lines' => config('app.address_lines', []),
                'postal_address' => config('app.postal_address'),
                'working_hour' => config('app.working_hour'),
                'working_hours' => config('app.working_hours'),
                'google_map' => config('app.google_map'),
            ],
            'important_links' => config('important_links'),
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => $this->resolveAuthShare($request),
            'subfeatures' => Subfeatures::tree(),
            'mustVerifyEmail' => EmailVerification::enabledForUser($request->user()),
            'ziggy' => fn (): array => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'headerVersion' => config('versionSwitcher.theme.header', 'regular'),
            'topHeaderVersion' => config('versionSwitcher.theme.top_header', ''),
            'appointmentVersion' => config('versionSwitcher.theme.appointment', ''),
            'dpdpConsentVersion' => config('versionSwitcher.theme.dpdp_consent', ''),
            'footerVersion' => config('versionSwitcher.theme.footer', ''),
            'ctaBarVersion' => config('versionSwitcher.theme.cta_bar', ''),
            'scrollToTop' => config('versionSwitcher.theme.scroll_to_top', ''),
            'googleMapEnabled' => (bool) config('versionSwitcher.theme.google_map', false),
            // Public reCAPTCHA config for `<InputDiv type="recaptcha">` (no secret).
            'captcha' => fn (): array => \App\Support\Recaptcha::frontendConfig(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'warning' => fn () => $request->session()->get('warning'),
                'error' => fn () => $request->session()->get('error'),
                'status' => fn () => $request->session()->get('status'),
                'status_class' => fn () => $request->session()->get('status_class'),
                // Unique per-response token so identical repeated messages still
                // re-trigger the frontend toast (which keys its effect on this id).
                'id' => fn () => $request->session()->has('success')
                    || $request->session()->has('warning')
                    || $request->session()->has('error')
                    || $request->session()->has('status')
                    ? (string) Str::uuid()
                    : null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveAuthShare(Request $request): array
    {
        $user = $request->user();
        $unreadNotifications = $user
            ? $user->unreadNotifications()->take(10)->get()->map(function ($notification) {
                $arr = $notification->toArray();
                $arr['created_date_time'] = $notification->created_at?->format('jS F Y, h:i A');
                $arr['href'] = Route::has('notification.show')
                    ? route('notification.show', $notification->id)
                    : '#';

                return $arr;
            })->values()
            : [];

        return [
            'user' => $user,
            'settings' => fn () => app(\App\Services\Common\AuthPageOptions::class)->get(),
            'dashboard_url' => Route::has('dashboard') ? route('dashboard') : url('/dashboard'),
            'unread_notifications_count' => $user ? $user->unreadNotifications()->count() : 0,
            'unread_notifications' => $unreadNotifications,
        ];
    }
}
