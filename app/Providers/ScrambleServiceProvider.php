<?php

namespace App\Providers;

use App\Support\Scramble\ApiAuthOperationExtension;
use App\Support\Scramble\ApiRenderResponseOperationExtension;
use App\Support\Scramble\CompactFunctionReturnTypeExtension;
use App\Support\Scramble\ControllerRenderMethodReturnTypeExtension;
use App\Support\Scramble\PaginatedArrayItemsTypeToSchema;
use App\Support\Scramble\PaginatorThroughMethodReturnTypeExtension;
use App\Support\Scramble\RoleFeatureApiTagResolver;
use App\Support\Scramble\RoleFeatureOpenApiDecorator;
use Dedoc\Scramble\Generator;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\OperationBuilder;
use Illuminate\Support\ServiceProvider;

class ScrambleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! class_exists(Scramble::class)) {
            return;
        }

        Scramble::registerExtensions([
            ApiAuthOperationExtension::class,
            CompactFunctionReturnTypeExtension::class,
            ControllerRenderMethodReturnTypeExtension::class,
            PaginatorThroughMethodReturnTypeExtension::class,
            PaginatedArrayItemsTypeToSchema::class,
        ]);
        Scramble::configure()->withOperationTransformers(ApiRenderResponseOperationExtension::class);
        Scramble::resolveTagsUsing([RoleFeatureApiTagResolver::class, 'resolve']);

        $this->app->extend(Generator::class, function (Generator $generator) {
            return new RoleFeatureOpenApiDecorator($generator, $this->app->make(OperationBuilder::class));
        });
    }
}
