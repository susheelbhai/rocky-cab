<?php

use App\Http\Middleware\AddContentSecurityPolicy;
use App\Http\Middleware\AddHstsHeader;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\EnsureApiRole;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            if (file_exists(base_path('routes/api.php'))) {
                require base_path('routes/api.php');
            }
        },
    )

    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(AddHstsHeader::class);
        $middleware->append(AddContentSecurityPolicy::class);

        $middleware->alias([
            'auth' => Authenticate::class,
            'api.role' => EnsureApiRole::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        Authenticate::redirectUsing(function ($request) {
            // API routes should never redirect — return null to throw AuthenticationException
            if ($request->is('api/*') || $request->is('api')) {
                return null;
            }

            $path = explode('/', $request->getPathInfo());
            if (in_array('admin', $path)) {
                return route('admin.login');
            }
            if (in_array('partner', $path)) {
                return route('partner.login');
            }

            return route('login');
        });

        RedirectIfAuthenticated::redirectUsing(function ($request) {
            $path = explode('/', $request->getPathInfo());
            if (in_array('admin', $path)) {
                return route('admin.dashboard');
            }
            if (in_array('partner', $path)) {
                return route('partner.dashboard');
            }

            return route('dashboard');
        });

        $middleware->validateCsrfTokens(except: [
            'pay',
            'callback_url',
            'webhook/*',
            'checkPayment',
            'paymentSuccess',
            'paymentFailed',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Render API exceptions as JSON envelope
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*') && ! $request->is('api')) {
                return null;
            }

            if ($e instanceof ValidationException) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                    'status_code' => 422,
                ], 422);
            }

            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated',
                    'status_code' => 401,
                ], 401);
            }

            if ($e instanceof ModelNotFoundException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resource not found',
                    'status_code' => 404,
                ], 404);
            }

            if ($e instanceof HttpException) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage() ?: 'Error',
                    'status_code' => $e->getStatusCode(),
                ], $e->getStatusCode());
            }

            return response()->json([
                'success' => false,
                'message' => 'Server error',
                'status_code' => 500,
            ], 500);
        });
    })->create();
