<?php

namespace App\Http\Controllers\Auth\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Inertia\Response;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|Response|View|JsonResponse
    {
        return $request->user()->hasVerifiedEmail()
                    ? $this->respond('intended:partner.dashboard', '')
                    : $this->render('auth.partner.verify-email');
    }
}
