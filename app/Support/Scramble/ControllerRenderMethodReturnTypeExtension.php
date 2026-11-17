<?php

namespace App\Support\Scramble;

use App\Http\Controllers\Controller;
use Dedoc\Scramble\Infer\Extensions\Event\MethodCallEvent;
use Dedoc\Scramble\Infer\Extensions\MethodReturnTypeExtension;
use Dedoc\Scramble\Support\Type\ArrayItemType_;
use Dedoc\Scramble\Support\Type\ArrayType;
use Dedoc\Scramble\Support\Type\BooleanType;
use Dedoc\Scramble\Support\Type\Generic;
use Dedoc\Scramble\Support\Type\KeyedArrayType;
use Dedoc\Scramble\Support\Type\Literal\LiteralBooleanType;
use Dedoc\Scramble\Support\Type\Literal\LiteralIntegerType;
use Dedoc\Scramble\Support\Type\Literal\LiteralStringType;
use Dedoc\Scramble\Support\Type\NullType;
use Dedoc\Scramble\Support\Type\ObjectType;
use Dedoc\Scramble\Support\Type\StringType;
use Dedoc\Scramble\Support\Type\Type;
use Dedoc\Scramble\Support\Type\Union;
use Illuminate\Http\JsonResponse;

class ControllerRenderMethodReturnTypeExtension implements MethodReturnTypeExtension
{
    public function shouldHandle(ObjectType $type): bool
    {
        return $type->isInstanceOf(Controller::class);
    }

    public function getMethodReturnType(MethodCallEvent $event): ?Type
    {
        return match ($event->name) {
            'render' => $this->renderResponse($event),
            'respond' => $this->respondResponse($event),
            default => null,
        };
    }

    private function renderResponse(MethodCallEvent $event): Generic
    {
        $payloadType = $event->getArg('data', 1, new ArrayType);

        return new Generic(JsonResponse::class, [
            $this->renderEnvelope($payloadType),
            new LiteralIntegerType(200),
            new ArrayType,
        ]);
    }

    private function respondResponse(MethodCallEvent $event): Generic
    {
        $dataType = $this->normalizeRespondDataType($event->getArg('data', 2, new NullType));
        $statusType = $event->getArg('status', 3, new LiteralIntegerType(200));

        return new Generic(JsonResponse::class, [
            $this->respondEnvelope($dataType),
            $statusType,
            new ArrayType,
        ]);
    }

    private function normalizeRespondDataType(Type $type): Type
    {
        if ($type instanceof KeyedArrayType && $type->items === []) {
            return new NullType;
        }

        if ($type instanceof ArrayType) {
            return new NullType;
        }

        return $type;
    }

    private function respondEnvelope(Type $dataType): KeyedArrayType
    {
        return new KeyedArrayType([
            new ArrayItemType_('success', new BooleanType),
            new ArrayItemType_('message', new StringType),
            new ArrayItemType_('data', $dataType instanceof NullType ? new NullType : Union::wrap([$dataType, new NullType])),
        ]);
    }

    private function renderEnvelope(Type $payloadType): KeyedArrayType
    {
        return new KeyedArrayType([
            new ArrayItemType_('success', new LiteralBooleanType(true)),
            new ArrayItemType_('data', $payloadType),
            new ArrayItemType_('message', new LiteralStringType('')),
        ]);
    }
}
