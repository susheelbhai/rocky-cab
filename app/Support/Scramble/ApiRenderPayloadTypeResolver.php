<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Infer\Scope\Scope;
use Dedoc\Scramble\Infer\Services\ReferenceTypeResolver;
use Dedoc\Scramble\Support\RouteInfo;
use Dedoc\Scramble\Support\Type\ArrayItemType_;
use Dedoc\Scramble\Support\Type\KeyedArrayType;
use Dedoc\Scramble\Support\Type\ObjectType;
use Dedoc\Scramble\Support\Type\Reference\AbstractReferenceType;
use Dedoc\Scramble\Support\Type\Reference\StaticMethodCallReferenceType;
use Dedoc\Scramble\Support\Type\Type;
use Dedoc\Scramble\Support\Type\UnknownType;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\Stmt\Return_;

class ApiRenderPayloadTypeResolver
{
    public function resolveRenderPayload(RouteInfo $routeInfo): ?Type
    {
        return $this->resolveMethodCallPayload($routeInfo, 'render', 1);
    }

    public function resolveRespondPayload(RouteInfo $routeInfo): ?Type
    {
        return $this->resolveMethodCallPayload($routeInfo, 'respond', 2);
    }

    private function resolveMethodCallPayload(RouteInfo $routeInfo, string $method, int $argumentIndex): ?Type
    {
        $methodNode = $routeInfo->methodNode();

        if ($methodNode === null) {
            return null;
        }

        try {
            $scope = $routeInfo->getScope();
        } catch (\RuntimeException) {
            return null;
        }

        $payload = null;

        foreach ($methodNode->stmts ?? [] as $stmt) {
            if (! $stmt instanceof Return_ || ! $stmt->expr instanceof Expr) {
                continue;
            }

            $extracted = $this->extractMethodCallPayload($stmt->expr, $method, $argumentIndex, $scope, $methodNode);

            if ($extracted !== null) {
                $payload = $extracted;
            }
        }

        return $payload;
    }

    private function extractMethodCallPayload(Expr $expr, string $method, int $argumentIndex, Scope $scope, ClassMethod $methodNode): ?Type
    {
        if (! $this->isThisMethodCall($expr, $method)) {
            return null;
        }

        /** @var MethodCall $expr */
        $payloadExpression = $expr->args[$argumentIndex]->value ?? null;

        return $method === 'respond'
            ? $this->resolveRespondPayloadExpression($payloadExpression, $scope, $methodNode)
            : $this->resolveRenderPayloadExpression($payloadExpression, $scope, $methodNode);
    }

    private function resolveRespondPayloadExpression(?Expr $expression, Scope $scope, ClassMethod $methodNode): ?Type
    {
        if ($expression === null) {
            return null;
        }

        if ($expression instanceof Expr\FuncCall && $expression->name instanceof Name && $expression->name->toString() === 'compact') {
            $payload = $this->resolveCompactCall($expression, $scope, $methodNode);

            return $payload->items === [] ? null : $payload;
        }

        if ($expression instanceof Array_) {
            $payload = $this->resolveArrayLiteral($expression, $scope, $methodNode);

            return $payload->items === [] ? null : $payload;
        }

        return null;
    }

    private function resolveRenderPayloadExpression(?Expr $expression, Scope $scope, ClassMethod $methodNode): ?Type
    {
        if ($expression === null) {
            return new KeyedArrayType([]);
        }

        if ($expression instanceof Expr\FuncCall && $expression->name instanceof Name && $expression->name->toString() === 'compact') {
            return $this->resolveCompactCall($expression, $scope, $methodNode);
        }

        if ($expression instanceof Array_) {
            return $this->resolveArrayLiteral($expression, $scope, $methodNode);
        }

        return null;
    }

    private function resolveArrayLiteral(Array_ $expression, Scope $scope, ClassMethod $methodNode): KeyedArrayType
    {
        $items = [];

        foreach ($expression->items as $item) {
            if (! $item instanceof Expr\ArrayItem || $item->value === null) {
                continue;
            }

            $key = $this->resolveArrayItemKey($item);

            if ($key === null) {
                continue;
            }

            $items[] = new ArrayItemType_(
                $key,
                $this->finalizeType(
                    $scope,
                    $this->resolveExpressionType($scope, $methodNode, $item->value),
                ),
            );
        }

        return new KeyedArrayType($items);
    }

    private function resolveArrayItemKey(Expr\ArrayItem $item): ?string
    {
        if ($item->key === null) {
            return null;
        }

        if ($item->key instanceof String_) {
            return $item->key->value;
        }

        if ($item->key instanceof Identifier) {
            return $item->key->name;
        }

        return null;
    }

    private function resolveExpressionType(Scope $scope, ClassMethod $methodNode, Expr $expression): Type
    {
        if ($expression instanceof Variable && is_string($expression->name)) {
            return $this->resolveAssignedVariableType($scope, $methodNode, $expression->name)
                ?? $this->resolveVariableType($scope, $expression->name, $expression)
                ?? $scope->getType($expression);
        }

        return $scope->getType($expression);
    }

    private function resolveCompactCall(Expr\FuncCall $expression, Scope $scope, ClassMethod $methodNode): KeyedArrayType
    {
        $items = [];

        foreach ($expression->args as $argument) {
            if (! $argument instanceof Node\Arg || ! $argument->value instanceof String_) {
                continue;
            }

            $variableName = $argument->value->value;

            $items[] = new ArrayItemType_(
                $variableName,
                $this->finalizeType(
                    $scope,
                    $this->resolveAssignedVariableType($scope, $methodNode, $variableName)
                        ?? $this->resolveVariableType($scope, $variableName, $expression)
                        ?? new UnknownType,
                ),
            );
        }

        return new KeyedArrayType($items);
    }

    private function resolveAssignedVariableType(Scope $scope, ClassMethod $methodNode, string $name): ?Type
    {
        return $this->findAssignedVariableType($scope, $methodNode->stmts ?? [], $name);
    }

    /**
     * @param  Stmt[]  $statements
     */
    private function findAssignedVariableType(Scope $scope, array $statements, string $name): ?Type
    {
        foreach ($statements as $statement) {
            if ($statement instanceof Expression) {
                $assign = $statement->expr;

                if ($assign instanceof Expr\Assign
                    && $assign->var instanceof Variable
                    && $assign->var->name === $name) {
                    return $this->finalizeType($scope, $scope->getType($assign->expr));
                }
            }

            $nestedStatements = match (true) {
                $statement instanceof Stmt\Try_ => $statement->stmts,
                $statement instanceof Stmt\If_ => array_merge(
                    $statement->stmts,
                    $statement->elseifs !== [] ? array_merge(...array_map(fn (Stmt\ElseIf_ $elseif) => $elseif->stmts, $statement->elseifs)) : [],
                    $statement->else !== null ? $statement->else->stmts : [],
                ),
                default => [],
            };

            if ($nestedStatements !== []) {
                $type = $this->findAssignedVariableType($scope, $nestedStatements, $name);

                if ($type !== null) {
                    return $type;
                }
            }
        }

        return null;
    }

    private function finalizeType(Scope $scope, Type $type): Type
    {
        if ($type instanceof AbstractReferenceType) {
            $resolved = ReferenceTypeResolver::getInstance()->resolve($scope, $type);

            if (! $resolved instanceof UnknownType) {
                return $this->finalizeType($scope, $resolved);
            }

            $eloquentType = $this->resolveEloquentQueryType($type);

            if ($eloquentType !== null) {
                return $eloquentType;
            }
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

    private function resolveVariableType(Scope $scope, string $name, Expr $context): ?Type
    {
        $variable = new Variable($name);
        $variable->setAttribute('startLine', $context->getAttribute('startLine') ?? PHP_INT_MAX);

        $currentScope = $scope;

        while ($currentScope !== null) {
            $type = $currentScope->getType($variable);

            if (! $type instanceof UnknownType) {
                return $type;
            }

            $currentScope = $currentScope->parentScope;
        }

        return $this->resolveFinalVariableType($scope, $name);
    }

    private function resolveFinalVariableType(Scope $scope, string $name): ?Type
    {
        while ($scope !== null) {
            $definitions = $scope->variables[$name] ?? [];

            if ($definitions !== []) {
                return $definitions[array_key_last($definitions)]['type'] ?? null;
            }

            $scope = $scope->parentScope;
        }

        return null;
    }

    private function isThisMethodCall(Expr $expr, string $method): bool
    {
        if (! $expr instanceof MethodCall) {
            return false;
        }

        if (! $expr->var instanceof Variable || $expr->var->name !== 'this') {
            return false;
        }

        if (! $expr->name instanceof Identifier) {
            return false;
        }

        return $expr->name->name === $method;
    }
}
