<?php

use App\Models\Auth\User;
use App\Support\InputSelectSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    config(['app.filter_async_threshold' => 50]);
});

test('exceedsThreshold is false when rows are at or below threshold', function () {
    User::factory()->count(50)->create();

    expect(InputSelectSource::exceedsThreshold(User::query()))->toBeFalse();
});

test('exceedsThreshold is true when rows are past threshold', function () {
    User::factory()->count(51)->create();

    expect(InputSelectSource::exceedsThreshold(User::query()))->toBeTrue();
});

test('make returns options payload when useAsync is false', function () {
    $payload = InputSelectSource::make(
        useAsync: false,
        options: [
            ['label' => 'All', 'value' => ''],
            ['label' => 'Acme', 'value' => '1'],
        ],
        searchUrl: 'https://example.test/search',
        staticOptions: [['label' => 'All', 'value' => '']],
        value: '1',
        selectedOption: ['label' => 'Acme', 'value' => '1'],
    );

    expect($payload)->toHaveKeys(['options', 'value', 'selectedOption'])
        ->and($payload)->not->toHaveKey('searchUrl')
        ->and($payload['options'])->toHaveCount(2)
        ->and($payload['value'])->toBe('1');
});

test('make returns searchUrl payload when useAsync is true', function () {
    $payload = InputSelectSource::make(
        useAsync: true,
        options: fn () => throw new RuntimeException('options should not be resolved in async mode'),
        searchUrl: 'https://example.test/search',
        staticOptions: [
            ['label' => 'All', 'value' => ''],
            ['label' => 'Direct', 'value' => 'direct'],
        ],
        value: 'direct',
    );

    expect($payload)->toHaveKey('searchUrl')
        ->and($payload['searchUrl'])->toBe('https://example.test/search')
        ->and($payload['options'])->toHaveCount(2)
        ->and($payload['value'])->toBe('direct')
        ->and($payload['options'][0]['value'])->toBe('')
        ->and($payload['options'][1]['value'])->toBe('direct');
});

test('make falls back to options when useAsync is true but searchUrl is missing', function () {
    $payload = InputSelectSource::make(
        useAsync: true,
        options: [['label' => 'Only', 'value' => '1']],
        searchUrl: null,
        value: '1',
    );

    expect($payload)->not->toHaveKey('searchUrl')
        ->and($payload['options'])->toHaveCount(1);
});

test('searchUrl resolves a registered route', function () {
    Route::get('/testing/select-source-search', fn () => response()->json(['results' => []]))
        ->name('testing.select-source-search');
    Route::getRoutes()->refreshNameLookups();

    expect(InputSelectSource::searchUrl('testing.select-source-search'))
        ->toBe(route('testing.select-source-search'));
});

test('searchUrl prefers api twin when render_type is json', function () {
    Route::get('/web/select-source-search', fn () => response()->json(['results' => []]))
        ->name('testing.select-source-search');
    Route::get('/api/select-source-search', fn () => response()->json(['results' => []]))
        ->name('api.testing.select-source-search');
    Route::getRoutes()->refreshNameLookups();

    request()->attributes->set('render_type', 'json');

    expect(InputSelectSource::searchUrl('testing.select-source-search'))
        ->toBe(route('api.testing.select-source-search'));
});

test('searchUrl returns null for an unregistered route', function () {
    expect(InputSelectSource::searchUrl('testing.route-that-does-not-exist'))->toBeNull();
});
