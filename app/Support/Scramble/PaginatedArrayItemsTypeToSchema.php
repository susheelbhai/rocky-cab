<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Extensions\TypeToSchemaExtension;
use Dedoc\Scramble\Support\Type\Generic;
use Dedoc\Scramble\Support\Type\IntegerType;
use Dedoc\Scramble\Support\Type\KeyedArrayType;
use Dedoc\Scramble\Support\Type\ObjectType;
use Dedoc\Scramble\Support\Type\Type;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class PaginatedArrayItemsTypeToSchema extends TypeToSchemaExtension
{
    public function shouldHandle(Type $type): bool
    {
        if (! $type instanceof Generic) {
            return false;
        }

        if (! in_array($type->name, [
            LengthAwarePaginator::class,
            Paginator::class,
            CursorPaginator::class,
        ], true)) {
            return false;
        }

        $itemType = $type->templateTypes[1] ?? null;

        return $itemType instanceof KeyedArrayType;
    }

    /**
     * @param  Generic  $type
     */
    public function toSchema(Type $type)
    {
        $itemType = $type->templateTypes[1];

        $fallbackPaginator = new Generic($type->name, [
            new IntegerType,
            new ObjectType(Model::class),
        ]);

        $paginatorSchema = $this->openApiTransformer->transform($fallbackPaginator);

        if (! is_array($paginatorSchema) || ! isset($paginatorSchema['properties']['data'])) {
            return $this->openApiTransformer->transform($itemType);
        }

        $paginatorSchema['properties']['data']['items'] = $this->openApiTransformer->transform($itemType);

        return $paginatorSchema;
    }
}
