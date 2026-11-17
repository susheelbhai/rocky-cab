<?php

use App\Services\Cab\SlugBuilder;

/**
 * Feature: rocky-cab-website, Property 6: Route slugs are unique and URL-safe
 *
 * **Validates: Requirements 4.6**
 */
function slugTestCityName(): string
{
    $pool = [
        '', ' ', '   ', 'Patna', 'Gaya', 'Bodh Gaya', 'पटना', 'गया', 'São Paulo', 'Zürich', 'München',
        '東京', 'القاهرة', 'Москва', "O'Brien", 'A/B', 'C&D', '!!!', '---', '..', 'Saint-Denis',
        'New  Delhi', 'Ranchi (JH)', "tab\tname", "line\nbreak", '😀', 'Café №5', 'to', 'Patna to Gaya',
    ];

    if (mt_rand(0, 3) === 0) {
        return $pool[mt_rand(0, count($pool) - 1)];
    }

    $chars = array_merge(
        str_split('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'),
        [' ', ' ', '-', '_', '.', ',', '/', '\\', '\'', '"', '&', '%', '#', 'é', 'ñ', 'ß', 'ü', 'क', 'म', '中', '😀']
    );
    $length = mt_rand(0, 14);
    $name = '';
    for ($i = 0; $i < $length; $i++) {
        $name .= $chars[mt_rand(0, count($chars) - 1)];
    }

    return $name;
}

test('route slugs are unique and url safe across generated inputs', function () {
    mt_srand(20260101);

    for ($i = 0; $i < 300; $i++) {
        $pickup = slugTestCityName();
        $drop = slugTestCityName();

        $probe = SlugBuilder::forRoute($pickup, $drop, fn (string $slug): bool => false);

        $used = [];
        $count = mt_rand(0, 6);
        for ($j = 0; $j < $count; $j++) {
            $used[] = $j === 0 ? $probe : $probe.'-'.($j + 1);
        }
        for ($j = 0, $extra = mt_rand(0, 5); $j < $extra; $j++) {
            $used[] = 'slug-'.mt_rand(0, 50);
        }
        if (mt_rand(0, 1) === 1) {
            $used[] = 'route';
        }

        $slug = SlugBuilder::forRoute($pickup, $drop, fn (string $candidate): bool => in_array($candidate, $used, true));

        expect($used)->not->toContain($slug)
            ->and($slug)->toMatch('/^[a-z0-9-]+$/');
    }
});

test('slug builder falls back to a safe slug for empty names', function () {
    $slug = SlugBuilder::forRoute('', '', fn (string $slug): bool => $slug === 'to');

    expect($slug)->toMatch('/^[a-z0-9-]+$/')->not->toBe('to');
});
