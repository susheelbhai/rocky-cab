<?php

namespace App\Support\Scramble;

use App\Http\Controllers\Controller;
use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Infer\Scope\GlobalScope;
use Dedoc\Scramble\Infer\Scope\Scope;
use Dedoc\Scramble\Infer\Services\ReferenceTypeResolver;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Reference;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\RouteInfo;
use Dedoc\Scramble\Support\Type\ArrayItemType_;
use Dedoc\Scramble\Support\Type\ArrayType;
use Dedoc\Scramble\Support\Type\Generic;
use Dedoc\Scramble\Support\Type\KeyedArrayType;
use Dedoc\Scramble\Support\Type\Literal\LiteralBooleanType;
use Dedoc\Scramble\Support\Type\Literal\LiteralIntegerType;
use Dedoc\Scramble\Support\Type\Literal\LiteralStringType;
use Dedoc\Scramble\Support\Type\ObjectType;
use Dedoc\Scramble\Support\Type\Reference\AbstractReferenceType;
use Dedoc\Scramble\Support\Type\Reference\StaticMethodCallReferenceType;
use Dedoc\Scramble\Support\Type\Type;
use Dedoc\Scramble\Support\Type\UnknownType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\AbstractPaginator;

class ApiRenderResponseOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        if (! str_starts_with($routeInfo->route->uri(), 'api/')) {
            return;
        }

        $className = $routeInfo->className();

        if ($className === null || ! is_subclass_of($className, Controller::class)) {
            return;
        }

        $resolver = new ApiRenderPayloadTypeResolver;
        $renderPayload = $resolver->resolveRenderPayload($routeInfo);
        $respondPayload = $resolver->resolveRespondPayload($routeInfo);
        $payloadType = $renderPayload ?? $respondPayload;

        if ($payloadType === null) {
            return;
        }

        $isRespondPayload = $respondPayload !== null && $renderPayload === null;

        $scope = $this->resolveRouteScope($routeInfo);
        $payloadType = $this->normalizePayloadType($payloadType, $scope);

        if ($this->payloadHasUnknownValues($payloadType)) {
            return;
        }

        $responseType = new Generic(JsonResponse::class, [
            $isRespondPayload ? $this->respondEnvelope($payloadType) : $this->renderEnvelope($payloadType),
            new LiteralIntegerType(200),
            new ArrayType,
        ]);

        $documentedResponse = $this->openApiTransformer->toResponse($responseType);

        if (! $documentedResponse instanceof Response) {
            return;
        }

        $this->replaceJsonResponse($operation, $documentedResponse);
    }

    private function resolveRouteScope(RouteInfo $routeInfo): Scope
    {
        try {
            return $routeInfo->getScope();
        } catch (\RuntimeException) {
            return new GlobalScope;
        }
    }

    private function normalizePayloadType(Type $payloadType, Scope $scope): Type
    {
        if (! $payloadType instanceof KeyedArrayType) {
            return $payloadType;
        }

        $items = [];

        foreach ($payloadType->items as $item) {
            $items[] = new ArrayItemType_($item->key, $this->normalizePayloadValue($item->value, $scope));
        }

        return new KeyedArrayType($items);
    }

    private function normalizePayloadValue(Type $type, Scope $scope): Type
    {
        if ($type instanceof AbstractReferenceType) {
            $resolved = ReferenceTypeResolver::getInstance()->resolve($scope, $type);

            if (! $resolved instanceof UnknownType) {
                return $this->normalizePayloadValue($resolved, $scope);
            }

            $eloquentType = $this->resolveEloquentQueryType($type);

            if ($eloquentType !== null) {
                return $eloquentType;
            }
        }

        if ($type instanceof Generic && $type->isInstanceOf(AbstractPaginator::class)) {
            return $type;
        }

        return $type;
    }

    private function resolveEloquentQueryType(AbstractReferenceType $type): ?ObjectType
    {
        if (! $type instanceof StaticMethodCallReferenceType) {
            return null;
        }

        if (! in_array($type->methodName, ['find', 'findOrFail', 'first', 'firstOrFail', 'firstWhere'], true)) {
            return null;
        }

        $className = is_string($type->callee) ? ltrim($type->callee, '\\') : null;

        if ($className === null || ! is_subclass_of($className, Model::class)) {
            return null;
        }

        return new ObjectType($className);
    }

    private function payloadHasUnknownValues(Type $payloadType): bool
    {
        if (! $payloadType instanceof KeyedArrayType) {
            return $payloadType instanceof UnknownType;
        }

        foreach ($payloadType->items as $item) {
            if ($item->value instanceof UnknownType) {
                return true;
            }
        }

        return false;
    }

    private function renderEnvelope(Type $payloadType): KeyedArrayType
    {
        return new KeyedArrayType([
            new ArrayItemType_('success', new LiteralBooleanType(true)),
            new ArrayItemType_('data', $payloadType),
            new ArrayItemType_('message', new LiteralStringType('')),
        ]);
    }

    private function respondEnvelope(Type $payloadType): KeyedArrayType
    {
        return new KeyedArrayType([
            new ArrayItemType_('success', new LiteralBooleanType(true)),
            new ArrayItemType_('message', new LiteralStringType('')),
            new ArrayItemType_('data', $payloadType),
        ]);
    }

    private function replaceJsonResponse(Operation $operation, Response $response): void
    {
        if ($operation->responses === null) {
            return;
        }

        foreach ($operation->responses as $index => $existingResponse) {
            $resolved = $existingResponse instanceof Reference ? $existingResponse->resolve() : $existingResponse;

            if (! $resolved instanceof Response || (int) $resolved->code !== 200) {
                continue;
            }

            $operation->responses[$index] = $response;

            return;
        }
    }
}
