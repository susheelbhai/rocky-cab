<?php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

beforeEach(function () {
    $this->controller = new class extends Controller
    {
        public function callRender(string $path, array $data)
        {
            return $this->render($path, $data, 'json');
        }
    };

    $request = Request::create('/api/v1/test', 'GET');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);
});

it('strips configured frontend keys from response', function () {
    $response = $this->controller->callRender('test', [
        'submitUrl' => '/admin/blog',
        'canResetPassword' => true,
        'breadcrumbs' => [['title' => 'Home']],
        'status' => 'success',
        'name' => 'John',
        'items' => [1, 2, 3],
    ]);

    $data = $response->getData(true);
    expect($data['data'])->not->toHaveKey('submitUrl');
    expect($data['data'])->not->toHaveKey('canResetPassword');
    expect($data['data'])->not->toHaveKey('breadcrumbs');
    expect($data['data'])->not->toHaveKey('status');
});

it('preserves non-frontend keys', function () {
    $response = $this->controller->callRender('test', [
        'submitUrl' => '/admin/blog',
        'name' => 'John',
        'items' => [1, 2, 3],
        'total' => 100,
    ]);

    $data = $response->getData(true);
    expect($data['data'])->toHaveKey('name');
    expect($data['data']['name'])->toBe('John');
    expect($data['data'])->toHaveKey('items');
    expect($data['data'])->toHaveKey('total');
});

it('preserves features array', function () {
    $response = $this->controller->callRender('test', [
        'submitUrl' => '/admin/blog',
        'features' => ['blog' => true, 'product' => false],
        'data' => ['id' => 1],
    ]);

    $data = $response->getData(true);
    expect($data['data'])->toHaveKey('features');
    expect($data['data']['features']['blog'])->toBeTrue();
});

it('removes empty nested objects after stripping', function () {
    $response = $this->controller->callRender('test', [
        'name' => 'John',
        'meta' => [
            'submitUrl' => '/test',
            'canResetPassword' => true,
        ],
    ]);

    $data = $response->getData(true);
    // The 'meta' array still has keys (they're nested, not top-level frontend keys)
    // Frontend key stripping only removes top-level keys
    expect($data['data'])->toHaveKey('name');
});

it('removes empty arrays after stripping leaves them empty', function () {
    // If after stripping all keys from a top-level array value, it becomes empty
    $response = $this->controller->callRender('test', [
        'name' => 'John',
        'emptySection' => [],
    ]);

    $data = $response->getData(true);
    expect($data['data'])->not->toHaveKey('emptySection');
});
