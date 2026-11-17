<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Infer\Extensions\Event\FunctionCallEvent;
use Dedoc\Scramble\Infer\Extensions\FunctionReturnTypeExtension;
use Dedoc\Scramble\Support\Type\ArrayItemType_;
use Dedoc\Scramble\Support\Type\ArrayType;
use Dedoc\Scramble\Support\Type\KeyedArrayType;
use Dedoc\Scramble\Support\Type\Literal\LiteralStringType;
use Dedoc\Scramble\Support\Type\Type;
use Dedoc\Scramble\Support\Type\UnknownType;
use PhpParser\Node\Expr\Variable;

class CompactFunctionReturnTypeExtension implements FunctionReturnTypeExtension
{
    public function shouldHandle(string $name): bool
    {
        return $name === 'compact';
    }

    public function getFunctionReturnType(FunctionCallEvent $event): ?Type
    {
        $items = [];

        foreach ($event->arguments->all() as $argType) {
            $variableName = $this->resolveVariableName($argType);

            if ($variableName === null) {
                continue;
            }

            $items[] = new ArrayItemType_(
                $variableName,
                $this->resolveVariableType($event, $variableName) ?? new UnknownType,
            );
        }

        if ($items === []) {
            return new ArrayType;
        }

        return new KeyedArrayType($items);
    }

    private function resolveVariableName(Type $argType): ?string
    {
        if ($argType instanceof LiteralStringType) {
            return $argType->value;
        }

        return null;
    }

    private function resolveVariableType(FunctionCallEvent $event, string $name): ?Type
    {
        $variable = new Variable($name);
        $variable->setAttribute('startLine', PHP_INT_MAX);

        $scopes = [$event->scope];

        $parent = $event->scope->parentScope;

        while ($parent !== null) {
            $scopes[] = $parent;
            $parent = $parent->parentScope;
        }

        foreach ($scopes as $scope) {
            $type = $scope->getType($variable);

            if (! $type instanceof UnknownType) {
                return $type;
            }
        }

        return null;
    }
}
