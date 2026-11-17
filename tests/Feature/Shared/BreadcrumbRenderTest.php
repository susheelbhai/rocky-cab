<?php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

beforeEach(function () {
    $this->controller = new class extends Controller
    {
        public function callWithBreadcrumbs(string $renderType, array $data = [])
        {
            $this->breadcrumbs([
                ['title' => 'Blog', 'href' => '/admin/blog'],
                ['title' => 'Create'],
            ]);

            return $this->render('test/path', $data, $renderType);
        }
    };
});

it('strips helper breadcrumbs from json responses', function () {
    $request = Request::create('/api/v1/test', 'GET');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callWithBreadcrumbs('json', ['name' => 'John']);
    $data = $response->getData(true);

    expect($data['data'])->toHaveKey('name');
    expect($data['data'])->not->toHaveKey('breadcrumbs');
});

it('returns an inertia response when breadcrumbs are set', function () {
    $request = Request::create('/test', 'GET');
    $request->attributes->set('render_type', 'inertia');
    app()->instance('request', $request);

    $response = $this->controller->callWithBreadcrumbs('inertia');

    expect($response)->toBeInstanceOf(\Inertia\Response::class);
});

it('shares breadcrumbs with blade views', function () {
    $request = Request::create('/test', 'GET');
    $request->attributes->set('render_type', 'blade');
    app()->instance('request', $request);

    try {
        $this->controller->callWithBreadcrumbs('blade');
    } catch (InvalidArgumentException) {
        // test/path is not a registered view; share happens before view resolution
    }

    expect(View::shared('breadcrumbs'))->toBe([
        ['title' => 'Blog', 'href' => '/admin/blog'],
        ['title' => 'Create'],
    ]);
});
