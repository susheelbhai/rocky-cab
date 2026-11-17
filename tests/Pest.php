<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\DuskTestCase;
use Tests\TestCase;

pest()->extend(DuskTestCase::class)
    ->in('Browser');

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Api');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function adminRouteUrl(string $route, array $parameters = []): string
{
    if (str_starts_with($route, '/')) {
        return $route;
    }

    return route($route, $parameters, false);
}

function adminResourceRoutes(string $resource, bool $hasShow = true, bool $hasDestroy = true): array
{
    $routes = [
        ['GET', "admin.{$resource}.index", []],
        ['GET', "admin.{$resource}.create", []],
        ['POST', "admin.{$resource}.store", []],
        ['GET', "admin.{$resource}.edit", [1]],
        ['PUT', "admin.{$resource}.update", [1]],
    ];

    if ($hasShow) {
        $routes[] = ['GET', "admin.{$resource}.show", [1]];
    }

    if ($hasDestroy) {
        $routes[] = ['DELETE', "admin.{$resource}.destroy", [1]];
    }

    return $routes;
}

foreach (glob(__DIR__.'/Feature/helpers/*.php') ?: [] as $helper) {
    require_once $helper;
}

require __DIR__.'/Browser/helpers/dusk.php';
