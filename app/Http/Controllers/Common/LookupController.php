<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Services\Common\AppConfigOptions;
use App\Services\Common\AuthPageOptions;
use App\Services\Common\FaqCategoryOptions;
use App\Services\Common\StateOptions;
use App\Services\Common\WebsiteBrandingOptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    /**
     * Native-safe subset of config/app.php.
     */
    public function appConfig(AppConfigOptions $appConfigOptions): JsonResponse
    {
        return $this->render('common/lookup/app-config', [
            'app' => $appConfigOptions->forNative(),
        ]);
    }

    public function states(StateOptions $stateOptions): JsonResponse
    {
        return $this->render('common/lookup/states', [
            'states' => $stateOptions->list(),
        ]);
    }

    /**
     * InputSelectSource payload for native state pickers (sync options or async searchUrl).
     */
    public function stateSource(Request $request, StateOptions $stateOptions): JsonResponse
    {
        return $this->render('common/lookup/states-source', [
            'source' => $stateOptions->selectSource(
                value: (string) $request->query('value', ''),
                withGstCode: $request->boolean('with_gst_code'),
            ),
        ]);
    }

    /**
     * Public async-select search for states (used by InputSelectSource).
     */
    public function stateSearch(Request $request, StateOptions $stateOptions): JsonResponse
    {
        $withGstCode = $request->boolean('with_gst_code');

        return response()->json([
            'results' => $stateOptions->search(
                (string) $request->query('q', ''),
                $withGstCode,
            ),
        ]);
    }

    public function branding(WebsiteBrandingOptions $websiteBrandingOptions): JsonResponse
    {
        return $this->render('common/lookup/branding', [
            'settings' => $websiteBrandingOptions->get(),
        ]);
    }

    public function auth(AuthPageOptions $authPageOptions): JsonResponse
    {
        return $this->render('common/lookup/auth', $authPageOptions->get());
    }

    public function faqCategories(FaqCategoryOptions $faqCategoryOptions): JsonResponse
    {
        return $this->render('common/lookup/faq-categories', [
            'faq_categories' => $faqCategoryOptions->list(),
        ]);
    }
}
