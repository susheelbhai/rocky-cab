<?php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

beforeEach(function () {
    $this->controller = new class extends Controller
    {
        public function callRender(string $path, array $data, ?string $renderType = null)
        {
            return $this->render($path, $data, $renderType);
        }
    };
});

it('returns JSON envelope when render_type is json', function () {
    $request = Request::create('/api/v1/test', 'GET');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callRender('test/path', ['name' => 'John', 'age' => 30], 'json');

    expect($response->getStatusCode())->toBe(200);

    $data = $response->getData(true);
    expect($data)->toHaveKeys(['success', 'data', 'message']);
    expect($data['success'])->toBeTrue();
    expect($data['data']['name'])->toBe('John');
    expect($data['data']['age'])->toBe(30);
    expect($data['message'])->toBe('');
});

it('returns Inertia response when render_type is inertia', function () {
    $request = Request::create('/test', 'GET');
    $request->attributes->set('render_type', 'inertia');
    app()->instance('request', $request);

    $response = $this->controller->callRender('test/path', ['name' => 'John'], 'inertia');

    // Inertia returns an Inertia\Response object
    expect($response)->toBeInstanceOf(\Inertia\Response::class);
});

it('serializes paginator in JSON mode', function () {
    $request = Request::create('/api/v1/test', 'GET');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $items = collect(range(1, 15));
    $paginator = new LengthAwarePaginator($items, 100, 15, 1);

    $response = $this->controller->callRender('test/path', ['items' => $paginator], 'json');
    $data = $response->getData(true);

    expect($data['success'])->toBeTrue();
    expect($data['data']['items'])->toHaveKeys(['data', 'current_page', 'last_page', 'per_page', 'total']);
    expect($data['data']['items']['total'])->toBe(100);
    expect($data['data']['items']['per_page'])->toBe(15);
});

it('clamps per_page to 1 when below minimum', function () {
    $request = Request::create('/api/v1/test', 'GET', ['per_page' => '0']);
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $items = collect(range(1, 5));
    $paginator = new LengthAwarePaginator($items, 50, 15, 1);

    $response = $this->controller->callRender('test/path', ['items' => $paginator], 'json');
    $data = $response->getData(true);

    expect($data['data']['items']['per_page'])->toBeGreaterThanOrEqual(1);
});

it('clamps per_page to 100 when above maximum', function () {
    $request = Request::create('/api/v1/test', 'GET', ['per_page' => '500']);
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $items = collect(range(1, 15));
    $paginator = new LengthAwarePaginator($items, 50, 15, 1);

    $response = $this->controller->callRender('test/path', ['items' => $paginator], 'json');
    $data = $response->getData(true);

    expect($data['data']['items']['per_page'])->toBeLessThanOrEqual(100);
});

it('accepts per_page within valid range', function () {
    $request = Request::create('/api/v1/test', 'GET', ['per_page' => '50']);
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $items = collect(range(1, 15));
    $paginator = new LengthAwarePaginator($items, 100, 15, 1);

    $response = $this->controller->callRender('test/path', ['items' => $paginator], 'json');
    $data = $response->getData(true);

    expect($data['data']['items']['per_page'])->toBe(50);
});
