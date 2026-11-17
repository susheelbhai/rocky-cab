<?php

use App\Http\Controllers\Controller;
use App\Http\Middleware\ApiExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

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

// Property 1: JSON Envelope structure for all success responses
it('Property 1: JSON envelope has exactly success, data, message keys for any data', function () {
    for ($i = 0; $i < 100; $i++) {
        $randomData = [];
        $keyCount = rand(0, 10);
        for ($j = 0; $j < $keyCount; $j++) {
            $key = 'key_' . $j . '_' . uniqid();
            $randomData[$key] = match (rand(0, 3)) {
                0 => rand(1, 1000),
                1 => bin2hex(random_bytes(5)),
                2 => (bool) rand(0, 1),
                3 => ['nested' => rand(1, 100)],
            };
        }

        $response = $this->controller->callRender('test', $randomData);
        $json = $response->getData(true);

        expect($json)->toHaveKeys(['success', 'data', 'message']);
        expect($json['success'])->toBeTrue();
        expect($json['message'])->toBeString();
    }
})->group('property');

// Property 2: Frontend key stripping
it('Property 2: configured frontend keys never appear in output', function () {
    $frontendKeys = config('api.frontend_keys', ['submitUrl', 'canResetPassword', 'breadcrumbs', 'status']);

    for ($i = 0; $i < 100; $i++) {
        $data = ['realData' => 'value_' . $i];

        // Add random frontend keys
        foreach ($frontendKeys as $key) {
            if (rand(0, 1)) {
                $data[$key] = 'should_be_stripped_' . $i;
            }
        }

        $response = $this->controller->callRender('test', $data);
        $json = $response->getData(true);

        foreach ($frontendKeys as $key) {
            expect($json['data'])->not->toHaveKey($key);
        }
    }
})->group('property');

// Property 3: Non-frontend keys preserved
it('Property 3: all non-frontend keys are preserved unchanged', function () {
    $frontendKeys = config('api.frontend_keys', ['submitUrl', 'canResetPassword', 'breadcrumbs', 'status']);

    for ($i = 0; $i < 100; $i++) {
        $realKeys = [];
        $keyCount = rand(1, 5);
        for ($j = 0; $j < $keyCount; $j++) {
            $key = 'data_' . $j . '_' . $i;
            $realKeys[$key] = 'value_' . $j;
        }

        $data = array_merge($realKeys, ['submitUrl' => '/test', 'breadcrumbs' => []]);

        $response = $this->controller->callRender('test', $data);
        $json = $response->getData(true);

        foreach ($realKeys as $key => $value) {
            expect($json['data'])->toHaveKey($key);
            expect($json['data'][$key])->toBe($value);
        }
    }
})->group('property');

// Property 4: Empty nested objects removed
it('Property 4: empty arrays are removed from output', function () {
    for ($i = 0; $i < 50; $i++) {
        $data = [
            'name' => 'test_' . $i,
            'emptyArray' => [],
            'nonEmpty' => ['a' => 1],
        ];

        $response = $this->controller->callRender('test', $data);
        $json = $response->getData(true);

        expect($json['data'])->not->toHaveKey('emptyArray');
        expect($json['data'])->toHaveKey('nonEmpty');
        expect($json['data'])->toHaveKey('name');
    }
})->group('property');

// Property 5: Paginator serialization completeness
it('Property 5: serialized paginator contains all required fields', function () {
    $requiredFields = ['data', 'current_page', 'last_page', 'per_page', 'total', 'from', 'to'];

    for ($i = 0; $i < 20; $i++) {
        $total = rand(10, 200);
        $perPage = rand(5, 25);
        $items = collect(range(1, min($perPage, $total)));
        $paginator = new LengthAwarePaginator($items, $total, $perPage, 1);

        $response = $this->controller->callRender('test', ['items' => $paginator]);
        $json = $response->getData(true);

        foreach ($requiredFields as $field) {
            expect($json['data']['items'])->toHaveKey($field);
        }
    }
})->group('property');

// Property 6: per_page clamping
it('Property 6: per_page is always clamped to [1, 100]', function () {
    $testValues = array_merge(range(-10, 0), [1, 50, 99, 100, 101, 200, 500]);

    foreach ($testValues as $perPageInput) {
        $request = Request::create('/api/v1/test', 'GET', ['per_page' => (string) $perPageInput]);
        $request->attributes->set('render_type', 'json');
        app()->instance('request', $request);

        $items = collect(range(1, 5));
        $paginator = new LengthAwarePaginator($items, 50, 15, 1);

        $response = $this->controller->callRender('test', ['items' => $paginator]);
        $json = $response->getData(true);

        $resultPerPage = $json['data']['items']['per_page'];
        expect($resultPerPage)->toBeGreaterThanOrEqual(1);
        expect($resultPerPage)->toBeLessThanOrEqual(100);
    }
})->group('property');

// Property 7: Exception-to-JSON envelope formatting
it('Property 7: all exceptions produce valid JSON with success false, message, status_code', function () {
    $middleware = new ApiExceptionHandler;

    $exceptions = [
        new ValidationException(validator([], ['email' => 'required'])),
        new \Illuminate\Auth\AuthenticationException,
        new \Illuminate\Database\Eloquent\ModelNotFoundException,
        new \Symfony\Component\HttpKernel\Exception\HttpException(403, 'Forbidden'),
        new \Symfony\Component\HttpKernel\Exception\HttpException(429, 'Too many requests'),
        new \RuntimeException('Internal failure'),
        new \Exception('Generic error'),
        new \LogicException('Logic error'),
    ];

    foreach ($exceptions as $exception) {
        $request = Request::create('/api/v1/test', 'GET');
        $response = $middleware->handle($request, function () use ($exception) {
            throw $exception;
        });

        $json = $response->getData(true);
        expect($json['success'])->toBeFalse();
        expect($json['message'])->toBeString();
        expect($json['message'])->not->toBeEmpty();
        expect($json['status_code'])->toBeInt();
    }
})->group('property');

// Property 8: No internal details exposed in error responses
it('Property 8: unhandled exceptions never expose stack traces, file paths, or SQL', function () {
    $middleware = new ApiExceptionHandler;

    $sensitiveExceptions = [
        new \RuntimeException('SQLSTATE[42S02]: Base table not found: users'),
        new \RuntimeException('/Users/dev/app/Http/Controllers/TestController.php line 42'),
        new \Exception('Class "App\Models\Secret\Model" not found'),
        new \PDOException('SQLSTATE[HY000]: Connection refused'),
    ];

    foreach ($sensitiveExceptions as $exception) {
        $request = Request::create('/api/v1/test', 'GET');
        $response = $middleware->handle($request, function () use ($exception) {
            throw $exception;
        });

        $json = $response->getData(true);
        $jsonString = json_encode($json);

        expect($json['message'])->toBe('Server error');
        expect($jsonString)->not->toContain('SQLSTATE');
        expect($jsonString)->not->toContain('/Users/');
        expect($jsonString)->not->toContain('Controller.php');
        expect($jsonString)->not->toContain('trace');
    }
})->group('property');
