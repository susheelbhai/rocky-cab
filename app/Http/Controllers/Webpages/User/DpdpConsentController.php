<?php

namespace App\Http\Controllers\Webpages\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\StoreDpdpConsentRequest;
use App\Models\Webpages\DpdpConsentLog;
use App\Models\Webpages\PageDpdp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class DpdpConsentController extends Controller
{
    public function store(StoreDpdpConsentRequest $request): RedirectResponse|JsonResponse
    {
        $record = PageDpdp::query()->findOrFail(1);
        $choices = [];

        foreach ($record->purposes ?? [] as $purpose) {
            $key = $purpose['key'] ?? null;

            if (! is_string($key) || $key === '') {
                continue;
            }

            $choices[$key] = $request->boolean('purposes.'.$key) || ! empty($purpose['required']);
        }

        DpdpConsentLog::query()->create([
            'purposes' => $choices,
            'ip_hash' => hash('sha256', (string) $request->ip()),
            'user_agent' => Str::limit((string) $request->userAgent(), 512, ''),
        ]);

        $payload = json_encode([
            'purposes' => $choices,
            'accepted_at' => now()->toIso8601String(),
        ]);

        Cookie::queue(
            PageDpdp::COOKIE_NAME,
            is_string($payload) ? $payload : '{}',
            max(1, (int) $record->cookie_expiry_days) * 1440,
        );

        return $this->respond('back', 'Your consent preferences were saved');
    }
}
