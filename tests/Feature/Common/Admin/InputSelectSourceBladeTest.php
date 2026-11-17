<?php

use Illuminate\Support\Facades\Blade;

function renderSelectSourceBlade(array|ArrayObject $options): string
{
    return Blade::render(<<<'BLADE'
        @php
            $name = 'product_id';
            $label = 'Product';
            $labelClass = 'text-sm font-medium';
            $requiredMark = '';
            $required = '';
            $selectBase = 'select-base';
            $inputBase = 'input-base';
            $placeholder = 'Search product...';
            $value = '';
            $__formTheme = 'components.form.element';
            $attributes = new \Illuminate\View\ComponentAttributeBag([]);
            $errors = new \Illuminate\Support\ViewErrorBag([]);
        @endphp
        @include('components.form.element.inputs.input-select-source')
    BLADE, ['options' => $options]);
}

test('select-source blade twin renders async search when searchUrl is present', function () {
    $searchUrl = 'https://example.test/admin/stock/products/search';

    $html = renderSelectSourceBlade([
        'searchUrl' => $searchUrl,
        'value' => '',
        'selectedOption' => null,
    ]);

    expect($html)
        ->toContain('data-select-source-async="1"')
        ->toContain('data-search-url="'.$searchUrl.'"')
        ->toContain("endpoint.searchParams.set('q', term)")
        ->not->toContain('data-select-source-sync="1"');
});

test('select-source blade twin renders async search when options arrive as ArrayObject', function () {
    $searchUrl = 'https://example.test/admin/stock/products/search';

    $html = renderSelectSourceBlade(new ArrayObject([
        'searchUrl' => $searchUrl,
        'value' => '',
        'selectedOption' => null,
    ], ArrayObject::ARRAY_AS_PROPS));

    expect($html)
        ->toContain('data-select-source-async="1"')
        ->toContain('data-search-url="'.$searchUrl.'"')
        ->not->toContain('data-select-source-sync="1"');
});

test('select-source blade twin renders sync select when searchUrl is absent', function () {
    $html = renderSelectSourceBlade([
        'options' => [
            ['label' => 'Widget A', 'value' => '1'],
            ['label' => 'Widget B', 'value' => '2'],
        ],
        'value' => '',
        'selectedOption' => null,
    ]);

    expect($html)
        ->toContain('data-select-source-sync="1"')
        ->not->toContain('data-select-source-async="1"')
        ->toContain('name="product_id"');
});
