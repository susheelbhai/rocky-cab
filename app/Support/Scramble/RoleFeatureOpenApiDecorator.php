<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Generator;
use Dedoc\Scramble\GeneratorConfig;
use Dedoc\Scramble\Support\OperationBuilder;

class RoleFeatureOpenApiDecorator extends Generator
{
    public function __construct(
        private readonly Generator $generator,
        OperationBuilder $operationBuilder,
    ) {
        parent::__construct($operationBuilder);
    }

    /**
     * @return array<string, mixed>
     */
    public function __invoke(?GeneratorConfig $config = null): array
    {
        return RoleFeatureOpenApiBuilder::apply(($this->generator)($config));
    }
}
