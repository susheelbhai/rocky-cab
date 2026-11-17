<?php

namespace App\Http\Middleware;

use App\Helpers\Helper;
use App\Models\Auth\Admin;
use App\Models\Auth\Partner;
use App\Models\Auth\User;
use App\Models\Dashboard\Setting;
use App\Models\Webpages\ImportantLink;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PageDpdp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View as ViewFacade;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ShareDataMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $renderType = (string) config('app.render_type', 'blade');

        // Always share to Inertia — some routes use Inertia::render() directly
        // regardless of the global render_type setting (e.g., appearance page).
        Inertia::share([
            'auth' => function () {
                /** @var User|null $user */
                $user = Auth::user();
                $unreadNotifications = $user
                    ? $user->unreadNotifications()->take(10)->get()->map(fn ($n) => $n->toArray())
                    : [];

                return [
                    'user' => $user,
                    'dashboard_url' => route('dashboard'),
                    'unread_notifications_count' => count($unreadNotifications),
                    'unread_notifications' => $unreadNotifications,
                ];
            },
            'admin' => function () {
                /** @var Admin|null $user */
                $user = Auth::guard('admin')->user();
                $unreadNotifications = $user
                    ? $user->unreadNotifications()->take(10)->get()->map(fn ($n) => $n->toArray())
                    : [];

                return [
                    'user' => $user,
                    'permissions' => $user?->getAllPermissions()->pluck('name'),
                    'dashboard_url' => route('admin.dashboard'),
                    'unread_notifications_count' => count($unreadNotifications),
                    'unread_notifications' => $unreadNotifications,
                ];
            },
            'partner' => function () {
                /** @var Partner|null $user */
                $user = Auth::guard('partner')->user();
                $unreadNotifications = $user
                    ? $user->unreadNotifications()->take(10)->get()->map(fn ($n) => $n->toArray())
                    : [];

                return [
                    'user' => $user,
                    'permissions' => $user?->getAllPermissions()->pluck('name'),
                    'dashboard_url' => route('partner.dashboard'),
                    'unread_notifications_count' => count($unreadNotifications),
                    'unread_notifications' => $unreadNotifications,
                ];
            },

        ]);

        $settings = Cache::remember('shared_settings', 900, function () {
            return Setting::find(1)?->toArray();
        });

        $pageContact = Cache::remember('shared_page_contact', 900, function () {
            return PageContact::find(1)?->toArray();
        });

        $importantLinks = Cache::remember('shared_important_links', 900, function () {
            return ImportantLink::whereIsActive(1)->latest('id')->get()->toArray();
        });

        // Reconstruct model for View::share (Blade templates expect the model)
        $settingsModel = $settings ? (new Setting)->forceFill($settings) : null;
        ViewFacade::share('setting', $settingsModel);

        config([
            'important_links' => $importantLinks,
        ]);

        if ($settings) {
            config([
                'app.name' => $settings['app_name'] ?? null,
                'app.favicon' => $settings['favicon'] ?? null,
                'app.dark_logo' => $settings['dark_logo'] ?? null,
                'app.light_logo' => $settings['light_logo'] ?? null,
                'app.square_dark_logo' => $settings['square_dark_logo'] ?? null,
                'app.square_light_logo' => $settings['square_light_logo'] ?? null,
                'app.email' => $settings['email'] ?? null,
                'app.phone' => Helper::withCountryCode($settings['phone'] ?? null),
                'app.phone2' => Helper::withCountryCode($settings['phone2'] ?? null),
                'app.facebook' => $settings['facebook'] ?? null,
                'app.twitter' => $settings['twitter'] ?? null,
                'app.instagram' => $settings['instagram'] ?? null,
                'app.linkedin' => $settings['linkedin'] ?? null,
                'app.youtube' => $settings['youtube'] ?? null,
                'app.whatsapp' => '91'.($settings['whatsapp'] ?? ''),
                'app.working_hours' => $settings['working_hours'] ?? null,
                'app.address' => $settings['address'] ?? null,
                'app.address_lines' => \App\Support\LocalBusinessAddress::lines($settings['address'] ?? null),
                'app.postal_address' => \App\Support\LocalBusinessAddress::fromString(is_string($settings['address'] ?? null) ? $settings['address'] : null),
            ]);
        }

        if ($pageContact) {
            config([
                'app.working_hour' => $pageContact['working_hour'] ?? null,
                'app.google_map' => $pageContact['map_embad_url'] ?? null,
            ]);
        }

        // CTA buttons for header — define labels, icons, URLs, and visibility here.
        // All header variants (default/banner × regular/sticky × blade/inertia) read from this.
        $ctaButtons = [
            [
                'label' => 'Call Now',
                'icon' => 'phone',
                'svg' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>',
                'url' => config('app.phone') ? 'tel:'.config('app.phone') : null,
                'visible' => true,
                'style' => 'outline', // outline | solid
            ],
            [
                'label' => 'Book Appointment',
                'icon' => 'calendar',
                'svg' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
                'url' => '#appointment',
                'visible' => false,
                'style' => 'solid',
            ],
        ];

        config(['app.header_cta_buttons' => $ctaButtons]);

        $whatsappGreeting = (string) config('app.whatsapp_greeting', '');
        ViewFacade::share('whatsappGreeting', $whatsappGreeting);
        Inertia::share(['whatsappGreeting' => $whatsappGreeting]);

        Inertia::share([
            'headerCtaButtons' => $ctaButtons,
        ]);

        // Footer shared data — grouped links that can be flattened where needed.
        $footerLinks = [
            [
                'title' => 'Company',
                'items' => [
                    ['name' => 'About Us', 'url' => route('about')],
                    ['name' => 'Contact', 'url' => route('contact')],
                    ['name' => 'Download App', 'url' => route('download-app')],
                ],
            ],
            [
                'title' => 'Legal',
                'items' => [
                    ['name' => 'Privacy Policy', 'url' => route('privacy')],
                    ['name' => 'Terms & Conditions', 'url' => route('tnc')],
                    ...(Route::has('refund') ? [['name' => 'Cancellation & Refund Policy', 'url' => route('refund')]] : []),
                ],
            ],
        ];

        $footerSocialLinks = collect([
            ['name' => 'Facebook', 'url' => config('app.facebook'), 'icon' => 'fa-facebook-f'],
            ['name' => 'Twitter', 'url' => config('app.twitter'), 'icon' => 'fa-x-twitter'],
            ['name' => 'Instagram', 'url' => config('app.instagram'), 'icon' => 'fa-instagram'],
            ['name' => 'LinkedIn', 'url' => config('app.linkedin'), 'icon' => 'fa-linkedin-in'],
            ['name' => 'YouTube', 'url' => config('app.youtube'), 'icon' => 'fa-youtube'],
        ])->filter(fn ($link) => ! empty($link['url']))->values()->all();

        $footerData = [
            'links' => $footerLinks,
            'socialLinks' => $footerSocialLinks,
            'copyright' => '© '.date('Y').' '.config('app.name').'. All rights reserved.',
            'developed_by' => 'Developed by',
            'developed_by_name' => 'Digamite Private Limited',
            'developed_by_url' => 'https://digamite.com',
        ];

        ViewFacade::share('footerData', $footerData);
        Inertia::share(['footerData' => $footerData]);

        $dpdpRecord = null;
        if (class_exists(PageDpdp::class) && Schema::hasTable('page_dpdp')) {
            $dpdpRecord = Cache::remember('shared_dpdp_consent', 900, function () {
                return PageDpdp::query()->find(1)?->toArray();
            });
        }

        $dpdpConsent = null;
        if (is_array($dpdpRecord)) {
            $purposes = $dpdpRecord['purposes'] ?? [];
            if (is_string($purposes)) {
                $purposes = json_decode($purposes, true) ?: [];
            }

            $dpdpConsent = [
                'is_active' => (bool) ($dpdpRecord['is_active'] ?? false),
                'title' => $dpdpRecord['title'] ?? '',
                'description' => $dpdpRecord['description'] ?? '',
                'data_fiduciary_name' => $dpdpRecord['data_fiduciary_name'] ?? '',
                'grievance_email' => $dpdpRecord['grievance_email'] ?? null,
                'accept_label' => $dpdpRecord['accept_label'] ?? '',
                'reject_label' => $dpdpRecord['reject_label'] ?? '',
                'manage_label' => $dpdpRecord['manage_label'] ?? '',
                'save_label' => $dpdpRecord['save_label'] ?? '',
                'privacy_url' => ($dpdpRecord['privacy_url'] ?? null) ?: (Route::has('privacy') ? route('privacy') : '/privacy'),
                'cookie_expiry_days' => (int) ($dpdpRecord['cookie_expiry_days'] ?? 365),
                'purposes' => is_array($purposes) ? $purposes : [],
                'store_url' => Route::has('dpdp-consent.store') ? route('dpdp-consent.store') : '/dpdp-consent',
            ];
        }

        $hasDpdpConsent = class_exists(PageDpdp::class)
            && $request->cookies->has(PageDpdp::COOKIE_NAME);

        ViewFacade::share('dpdpConsent', $dpdpConsent);
        ViewFacade::share('hasDpdpConsent', $hasDpdpConsent);
        Inertia::share([
            'dpdpConsent' => $dpdpConsent,
            'hasDpdpConsent' => $hasDpdpConsent,
        ]);

        return $next($request);
    }
}
