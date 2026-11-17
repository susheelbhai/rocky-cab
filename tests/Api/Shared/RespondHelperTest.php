<?php

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

beforeEach(function () {
    $this->controller = new class extends Controller
    {
        public function callRespond(string $route, string $message, array $data = [], int $status = 200)
        {
            return $this->respond($route, $message, $data, $status);
        }
    };
});

it('returns JSON envelope when render_type is json', function () {
    $request = Request::create('/api/v1/test', 'POST');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('admin.dashboard', 'Item created successfully', ['id' => 1], 201);

    expect($response->getStatusCode())->toBe(201);

    $data = $response->getData(true);
    expect($data['success'])->toBeTrue();
    expect($data['message'])->toBe('Item created successfully');
    expect($data['data']['id'])->toBe(1);
});

it('returns redirect when render_type is not json', function () {
    $request = Request::create('/test', 'POST');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('admin.dashboard', 'Done');

    expect($response)->toBeInstanceOf(RedirectResponse::class);
    expect($response->getSession()->get('success'))->toBe('Done');
});

it('returns 200 status by default for JSON response', function () {
    $request = Request::create('/api/v1/test', 'POST');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('admin.dashboard', 'Updated');

    expect($response->getStatusCode())->toBe(200);
    $data = $response->getData(true);
    expect($data['success'])->toBeTrue();
    expect($data['message'])->toBe('Updated');
});

it('returns null data when no data array provided', function () {
    $request = Request::create('/api/v1/test', 'DELETE');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('admin.dashboard', 'Deleted');

    $data = $response->getData(true);
    expect($data['data'])->toBeNull();
});

it('redirects to intended URL on web when route uses intended prefix', function () {
    $intendedUrl = route('admin.profile.edit');
    $request = Request::create('/admin/email/verification-notification', 'POST');
    $session = app('session.store');
    $session->put('url.intended', $intendedUrl);
    $request->setLaravelSession($session);
    app()->instance('request', $request);

    $response = $this->controller->callRespond('intended:admin.dashboard', 'Already verified.');

    expect($response)->toBeInstanceOf(RedirectResponse::class);
    expect($response->getTargetUrl())->toBe($intendedUrl);
    expect($response->getSession()->get('success'))->toBe('Already verified.');
});

it('returns JSON for intended route when render_type is json', function () {
    $request = Request::create('/api/v1/admin/email/verification-notification', 'POST');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('intended:admin.dashboard', 'Already verified.');

    expect($response->getStatusCode())->toBe(200);
    $data = $response->getData(true);
    expect($data['success'])->toBeTrue();
    expect($data['message'])->toBe('Already verified.');
});

it('returns JSON with redirect_url when route uses url prefix', function () {
    $request = Request::create('/api/v1/user/notifications/1', 'GET');
    $request->attributes->set('render_type', 'json');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('url:https://example.com/orders/1', 'Notification opened.');

    expect($response->getStatusCode())->toBe(200);
    $data = $response->getData(true);
    expect($data['success'])->toBeTrue();
    expect($data['data']['redirect_url'])->toBe('https://example.com/orders/1');
});

it('redirects to arbitrary url on web when route uses url prefix', function () {
    $request = Request::create('/user/notifications/1', 'GET');
    app()->instance('request', $request);

    $response = $this->controller->callRespond('url:https://example.com/orders/1', 'Notification opened.');

    expect($response)->toBeInstanceOf(RedirectResponse::class);
    expect($response->getTargetUrl())->toBe('https://example.com/orders/1');
});
