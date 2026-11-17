<?php

namespace App\Http\Controllers\Auth\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->respond('dashboard', 'Email already verified');
        }

        $request->user()->sendEmailVerificationNotification();

        return $this->respond('back', 'verification-link-sent', [], 200, 'status');
    }
}
