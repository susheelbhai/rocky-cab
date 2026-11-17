<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard(Request $request)
    {
        $this->seo(title: 'Dashboard — Admin');

        return $this->render('dashboard/admin/index', [
            'status' => $this->sessionStatus($request),
        ]);
    }

    public function appearance()
    {
        $this->seo(title: 'Appearance settings — Admin');
        $this->breadcrumbs([
            ['title' => 'Appearance settings'],
        ]);

        return $this->render('dashboard/admin/appearance');
    }
}
