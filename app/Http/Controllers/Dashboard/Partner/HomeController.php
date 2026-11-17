<?php

namespace App\Http\Controllers\Dashboard\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class HomeController extends Controller
{
    public function dashboard(Request $request)
    {
        $this->seo(title: 'Dashboard — Partner');

        return $this->render('dashboard/partner/index', [
            'submitUrl' => route('partner.login'),
            'canResetPassword' => Route::has('password.request'),
            'status' => $this->sessionStatus($request),
        ]);
    }
}
