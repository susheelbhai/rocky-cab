<?php

use Illuminate\Support\Facades\Route;

it('API controllers using respond() allow JsonResponse in return type', function () {
    $violations = [];

    foreach (Route::getRoutes() as $route) {
        $uri = $route->uri();

        if (! str_starts_with($uri, 'api/v1')) {
            continue;
        }

        $action = $route->getAction('controller');

        if (! $action || ! str_contains($action, '@')) {
            continue;
        }

        [$controller, $method] = explode('@', $action);

        if (! class_exists($controller) || ! method_exists($controller, $method)) {
            continue;
        }

        $reflection = new ReflectionMethod($controller, $method);
        $returnType = $reflection->getReturnType();

        if ($returnType === null) {
            continue;
        }

        $typeName = $returnType instanceof ReflectionUnionType
            ? implode('|', array_map(fn (ReflectionNamedType $type) => $type->getName(), $returnType->getTypes()))
            : $returnType->getName();

        if (! str_contains($typeName, 'RedirectResponse')) {
            continue;
        }

        if (str_contains($typeName, 'JsonResponse')) {
            continue;
        }

        $startLine = $reflection->getStartLine();
        $endLine = $reflection->getEndLine();
        $file = $reflection->getFileName();
        $body = implode('', array_slice(file($file), $startLine - 1, $endLine - $startLine + 1));

        if (! str_contains($body, '$this->respond(') && ! str_contains($body, '$this->respondWithErrors(')) {
            continue;
        }

        $methods = implode('|', $route->methods());
        $violations[] = "{$methods} {$uri} → {$controller}@{$method}: {$typeName}";
    }

    expect($violations)->toBeEmpty(
        "API controllers using respond() must include JsonResponse in their return type:\n".implode("\n", $violations)
    );
});
