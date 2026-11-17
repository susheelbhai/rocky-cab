<?php

namespace App\Providers;

use App\Helpers\Helper;
use App\Http\Middleware\EnsureApiRole;
use App\Support\ConvertOriginalToWebp;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\TelescopeApplicationServiceProvider;
use Livewire\Livewire;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $loader = AliasLoader::getInstance();
        $loader->alias('Helper', Helper::class);

        if (config('app.env') === 'production') {
            $this->app->usePublicPath(base_path('public_html'));
        }

        $this->registerTelescope();
    }

    public function boot(): void
    {
        $this->configurePasswordResetUrls();
        $this->configureRateLimiting();
        $this->configureHomepageVitePriority();

        // Re-encode freshly uploaded raster originals to compressed WebP
        // before conversions run (SVG and WebP originals are skipped).
        Event::listen(MediaHasBeenAddedEvent::class, [ConvertOriginalToWebp::class, 'handle']);

        $this->app->booted(function () {
            /** @var Router $router */
            $router = $this->app->make(Router::class);
            $router->aliasMiddleware('api.role', EnsureApiRole::class);
        });

        // Load migrations from feature subdirectories
        $this->loadMigrationsFrom([
            database_path('migrations/Auth'),
            database_path('migrations/Blog'),
            database_path('migrations/Cab'),
            database_path('migrations/Common'),
            database_path('migrations/Dashboard'),
            database_path('migrations/Pricing'),
            database_path('migrations/Service'),
            database_path('migrations/Webpages'),
        ]);

        // Blade-only Livewire route overrides for custom public path setups.
        // Kept runtime-switchable via APP_RENDER_TYPE/config('app.render_type').
        $renderType = (string) config('app.render_type', 'blade');

        if ($renderType !== 'blade') {
            return;
        }

        if (! class_exists(Livewire::class)) {
            return;
        }

        // If you need these in local only, uncomment the env guard.
        // if (config('app.env') === 'local') {
        //     \Livewire\Livewire::setScriptRoute(function ($handle) {
        //         return Route::get('/{custom_path_after_root_url}/livewire/livewire.js', $handle);
        //     });
        //     \Livewire\Livewire::setUpdateRoute(function ($handle) {
        //         return Route::post('/{custom_path_after_root_url}/livewire/update', $handle);
        //     });
        // }
    }

    /**
     * Always build password-reset mail links from APP_URL (not the request host).
     */
    private function configurePasswordResetUrls(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token): string {
            $path = route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false);

            return rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
        });
    }

    private function registerTelescope(): void
    {
        if (! class_exists(TelescopeApplicationServiceProvider::class)) {
            return;
        }

        $this->app->register(TelescopeServiceProvider::class);
    }

    /**
     * On the public home route only, mark Vite module scripts as low priority
     * so they lose to the hero image, and load the stylesheet without blocking
     * first paint. Keep default JS modulepreload so Lighthouse can finish those
     * chunks instead of logging ERR_TIMED_OUT.
     */
    private function configureHomepageVitePriority(): void
    {
        Vite::useScriptTagAttributes(function (string $src, string $url, ?array $chunk, ?array $manifest): array {
            unset($src, $url, $chunk, $manifest);

            if (! request()->routeIs('home')) {
                return [];
            }

            return ['fetchpriority' => 'low'];
        });

        Vite::useStyleTagAttributes(function (string $src, string $url, ?array $chunk, ?array $manifest): array {
            unset($src, $url, $chunk, $manifest);

            if (! request()->routeIs('home') || Vite::isRunningHot()) {
                return [];
            }

            return [
                'media' => 'print',
                'onload' => "this.media='all'",
            ];
        });
    }

    /**
     * Configure the rate limiters for the API.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('api', function ($request) {
            return Limit::perMinute(config('api.rate_limits.general', 60))
                ->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api-auth', function ($request) {
            return Limit::perMinute(config('api.rate_limits.auth', 5))
                ->by($request->ip());
        });

        RateLimiter::for('booking-enquiry', function ($request) {
            return Limit::perMinute(5)->by($request->ip())->response(function ($request, array $headers) {
                $message = 'Too many requests. Please try again in a minute.';

                if ($request->expectsJson() || $request->attributes->get('render_type') === 'json') {
                    return response()->json(['success' => false, 'message' => $message], 429, $headers);
                }

                return redirect()->back()->withErrors(['throttle' => $message]);
            });
        });
    }
}
