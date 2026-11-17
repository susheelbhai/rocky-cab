<?php

use App\Support\Scramble\ApiAuthOperationExtension;
use App\Support\Scramble\RoleFeatureApiTagResolver;
use Dedoc\Scramble\Scramble;
use Tests\TestCase;

uses(TestCase::class);

test('scramble operation extensions load under the App namespace once published', function () {
    if (! class_exists(ApiAuthOperationExtension::class)) {
        expect(file_exists(app_path('Support/Scramble/ApiAuthOperationExtension.php')))->toBeFalse();

        return;
    }

    expect(class_exists(ApiAuthOperationExtension::class))->toBeTrue();
});

test('published scramble service provider registers the scramble tag resolver', function () {
    if (! class_exists(Scramble::class)) {
        test()->markTestSkipped('Scramble is not installed.');
    }

    if (! class_exists(RoleFeatureApiTagResolver::class)) {
        expect(Scramble::$tagResolver)->toBeNull();

        return;
    }

    expect(Scramble::$tagResolver)->toBeCallable();
});
