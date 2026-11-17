<?php

namespace App\Http\Controllers;

use App\Support\ComingSoon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComingSoonController extends Controller
{
    public function __invoke(Request $request): mixed
    {
        if ($request->is('api') || $request->is('api/*')) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Coming soon',
                'status_code' => 503,
            ], 503);
        }

        $pageData = ComingSoon::pageData();

        $this->seo(
            title: $pageData['heading'],
            description: $pageData['subtitle'],
        );

        return $this->render('common/user/coming-soon/index', $pageData);
    }
}
