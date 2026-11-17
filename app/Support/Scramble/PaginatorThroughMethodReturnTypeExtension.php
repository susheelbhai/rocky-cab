<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Infer\Extensions\AnyMethodReturnTypeExtension;
use Dedoc\Scramble\Infer\Extensions\Event\AnyMethodCallEvent;
use Dedoc\Scramble\Support\Type\FunctionType;
use Dedoc\Scramble\Support\Type\Generic;
use Dedoc\Scramble\Support\Type\IntegerType;
use Dedoc\Scramble\Support\Type\Type;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class PaginatorThroughMethodReturnTypeExtension implements AnyMethodReturnTypeExtension
{
    public function getMethodReturnType(AnyMethodCallEvent $event): ?Type
    {
        if ($event->name !== 'through') {
            return null;
        }

        $instance = $event->getInstance();

        if (! $instance instanceof Generic || ! $this->isPaginator($instance)) {
            return null;
        }

        $itemType = $this->resolveCallbackReturnType($event->getArg('callback', 0));

        if ($itemType === null) {
            return null;
        }

        return new Generic($instance->name, [
            $instance->templateTypes[0] ?? new IntegerType,
            $itemType,
        ]);
    }

    private function isPaginator(Generic $instance): bool
    {
        return $instance->isInstanceOf(LengthAwarePaginator::class)
            || $instance->isInstanceOf(Paginator::class)
            || $instance->isInstanceOf(CursorPaginator::class)
            || $instance->isInstanceOf(AbstractPaginator::class);
    }

    private function resolveCallbackReturnType(Type $callback): ?Type
    {
        if ($callback instanceof FunctionType) {
            $returnType = $callback->getReturnType();

            return $returnType instanceof Type ? $returnType : null;
        }

        return null;
    }
}
