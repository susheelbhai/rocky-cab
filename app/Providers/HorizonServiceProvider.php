<?php

namespace App\Providers;

use App\Models\Auth\Admin;
use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\Horizon;
use Laravel\Horizon\HorizonApplicationServiceProvider;

class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    protected function authorization(): void
    {
        $this->gate();

        Horizon::auth(function ($request): bool {
            if (! config('observability.horizon_enabled', false)) {
                return false;
            }

            $admin = $request->user('admin');

            return $admin !== null && Gate::forUser($admin)->check('viewHorizon');
        });
    }

    protected function gate(): void
    {
        Gate::define('viewHorizon', function ($user = null): bool {
            if (! $user instanceof Admin) {
                return false;
            }

            /** @var list<string> $emails */
            $emails = config('observability.horizon_emails', ['admin@example.com']);

            return in_array($user->email, $emails, true);
        });
    }
}
