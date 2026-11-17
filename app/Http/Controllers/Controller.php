<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\Str;
use Inertia\Inertia;

abstract class Controller
{
    private array $seoData = [];

    /**
     * @var array<int, array{title: string, href?: string}>
     */
    private array $breadcrumbItems = [];

    private bool $breadcrumbsSet = false;

    protected function seo(string $title, string $description = '', string $canonical = '', string $image = ''): static
    {
        $this->seoData = array_filter([
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'image' => $image,
        ]);

        return $this;
    }

    /**
     * @param  array<int, array{title: string, href?: string}>  $items
     */
    protected function breadcrumbs(array $items): static
    {
        $this->breadcrumbItems = $items;
        $this->breadcrumbsSet = true;

        return $this;
    }

    protected function render(string $path, array $data = [], $render_type = null)
    {
        $render_type ??= request()->attributes->get('render_type', config('app.render_type', 'blade'));
        $render_type = Str::lower($render_type);

        if ($this->breadcrumbsSet && ! array_key_exists('breadcrumbs', $data)) {
            $data['breadcrumbs'] = $this->breadcrumbItems;
        }

        if ($render_type === 'json') {
            return $this->renderJson($data);
        }

        if ($render_type === 'inertia') {
            $component = str_replace('.', '/', $path);

            if (! empty($this->seoData)) {
                Inertia::share('seo', $this->seoData);
            }

            return Inertia::render($component, $data);
        }

        // Blade mode: convert slashes to dots for view resolution
        // "blog/admin/index" → "blog.admin.index" → resources/views/features/blog/admin/index.blade.php
        $viewPath = str_replace('/', '.', $path);

        if (array_key_exists('breadcrumbs', $data)) {
            ViewFacade::share('breadcrumbs', $data['breadcrumbs']);
        }

        // Convert paginated array items to objects so Blade views can use $item->property syntax
        $data = $this->castPaginatedArraysToObjects($data);

        return view($viewPath, $data);
    }

    /**
     * Render a paginated page — returns JSON for AJAX infinite scroll requests,
     * otherwise renders the full page normally.
     * Use this instead of $this->render() on pages that support infinite scroll / load-more.
     */
    protected function paginateOrRender(string $path, array $data, string $paginationKey = 'data')
    {
        if (request()->wantsJson() && ! request()->header('X-Inertia')) {
            return response()->json($data[$paginationKey] ?? $data);
        }

        return $this->render($path, $data);
    }

    /**
     * When controllers use ->through() to shape paginated data as arrays (for Inertia/JSON),
     * Blade views may use either object syntax ($item->property) or array syntax ($item['property']).
     * This method converts paginated array items, collection items, and plain array data
     * to ArrayObject instances that support both access patterns.
     */
    private function castPaginatedArraysToObjects(array $data): array
    {
        foreach ($data as $key => $value) {
            if ($value instanceof LengthAwarePaginator || $value instanceof CursorPaginator) {
                $firstItem = $value->first();
                if (is_array($firstItem)) {
                    $value->through(fn ($item) => is_array($item) ? new \ArrayObject($item, \ArrayObject::ARRAY_AS_PROPS) : $item);
                }
            } elseif ($value instanceof Collection) {
                $firstItem = $value->first();
                if (is_array($firstItem)) {
                    $data[$key] = $value->map(fn ($item) => is_array($item) ? new \ArrayObject($item, \ArrayObject::ARRAY_AS_PROPS) : $item);
                }
            } elseif (is_array($value) && ! empty($value) && ! array_is_list($value)) {
                // Convert associative arrays (e.g. show page $data) to ArrayObject
                // so Blade views can use both $data->property and $data['property']
                $data[$key] = new \ArrayObject($value, \ArrayObject::ARRAY_AS_PROPS);
            }
        }

        return $data;
    }

    protected function sessionStatus(Request $request): mixed
    {
        return $request->hasSession() ? $request->session()->get('status') : null;
    }

    protected function respond(string $route, string $message, array $data = [], int $status = 200, string $flashKey = '', array|string|int|null $routeParams = null): RedirectResponse|JsonResponse
    {
        $renderType = request()->attributes->get('render_type');

        if (str_starts_with($route, 'url:') && $renderType === 'json') {
            $targetUrl = substr($route, strlen('url:'));
            $payload = $data ?: [];
            $payload['redirect_url'] = $targetUrl;

            return response()->json([
                'success' => $status < 400,
                'message' => $message,
                'data' => $payload ?: null,
            ], $status);
        }

        if ($renderType === 'json') {
            return response()->json([
                'success' => $status < 400,
                'message' => $message,
                'data' => $data ?: null,
            ], $status);
        }

        // Auto-determine flash key based on status if not explicitly provided
        if ($flashKey === '') {
            $flashKey = $status >= 400 ? 'error' : 'success';
        }

        if ($route === 'back') {
            return redirect()->back()->with($flashKey, $message);
        }

        if (str_starts_with($route, 'intended:')) {
            $fallbackRoute = substr($route, strlen('intended:'));

            return \App\Support\IntendedRedirect::to($fallbackRoute, $routeParams)
                ->with($flashKey, $message);
        }

        if (str_starts_with($route, 'url:')) {
            $targetUrl = substr($route, strlen('url:'));

            return redirect()->to($targetUrl)->with($flashKey, $message);
        }

        return redirect()->route($route, $routeParams)->with($flashKey, $message);
    }

    protected function respondWithErrors(array $errors, int $status = 422): RedirectResponse|JsonResponse
    {
        $renderType = request()->attributes->get('render_type');

        if ($renderType === 'json') {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $errors,
            ], $status);
        }

        return redirect()->back()->withErrors($errors);
    }

    private function renderJson(array $data): JsonResponse
    {
        $data = $this->stripFrontendKeys($data);
        $data = $this->serializePaginators($data);

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => '',
        ]);
    }

    private function stripFrontendKeys(array $data): array
    {
        $keysToStrip = config('api.frontend_keys', [
            'submitUrl', 'canResetPassword', 'breadcrumbs', 'status',
        ]);

        foreach ($keysToStrip as $key) {
            unset($data[$key]);
        }

        // Remove empty nested objects after stripping
        return array_filter($data, fn ($value) => ! is_array($value) || ! empty($value)
        );
    }

    private function serializePaginators(array $data): array
    {
        foreach ($data as $key => $value) {
            if ($value instanceof LengthAwarePaginator) {
                $perPage = min(max((int) request()->query('per_page', $value->perPage()), 1), config('api.per_page_max', 100));
                if ($perPage !== $value->perPage()) {
                    $value = $value->setPath($value->path())->through(fn ($item) => $item);
                }
                $paginated = $value->toArray();
                $paginated['per_page'] = $perPage;
                $data[$key] = $paginated;
            }
        }

        return $data;
    }
}
