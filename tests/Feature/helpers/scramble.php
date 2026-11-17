<?php

use Dedoc\Scramble\Generator;
use Dedoc\Scramble\GeneratorConfig;
use Dedoc\Scramble\Infer;
use Dedoc\Scramble\Infer\Context as InferContext;
use Dedoc\Scramble\Infer\Extensions\ExtensionsBroker;
use Dedoc\Scramble\Infer\Extensions\IndexBuildingBroker;
use Dedoc\Scramble\Infer\Reflector\ClassReflector;
use Dedoc\Scramble\Infer\Reflector\MethodReflector;
use Dedoc\Scramble\Infer\Scope\Index;
use Dedoc\Scramble\Infer\Scope\LazyShallowReflectionIndex;
use Dedoc\Scramble\Infer\Services\FileParser;
use Dedoc\Scramble\Infer\Services\ReferenceTypeResolver;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\IndexBuilders\PaginatorsCandidatesBuilder;

function resetScrambleReflectorCache(): void
{
    foreach ([MethodReflector::class, ClassReflector::class] as $class) {
        if (! class_exists($class)) {
            continue;
        }

        $property = new ReflectionClass($class)->getProperty('cache');
        $property->setAccessible(true);
        $property->setValue(null, []);
    }
}

function resetScrambleInferState(): void
{
    if (class_exists(InferContext::class)) {
        InferContext::reset();
    }

    resetScrambleReflectorCache();

    foreach ([
        Index::class,
        Infer::class,
        LazyShallowReflectionIndex::class,
        FileParser::class,
        ReferenceTypeResolver::class,
        ExtensionsBroker::class,
        IndexBuildingBroker::class,
        PaginatorsCandidatesBuilder::class,
    ] as $class) {
        if (class_exists($class)) {
            app()->forgetInstance($class);
        }
    }
}

function scrambleApiDocument(?GeneratorConfig $config = null): array
{
    resetScrambleInferState();

    $config ??= Scramble::configure();

    return app(Generator::class)($config);
}

function skipUnlessScrambleInstalled(): void
{
    if (! class_exists(Scramble::class)) {
        test()->markTestSkipped('Scramble is not installed.');
    }
}
