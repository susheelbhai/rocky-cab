<?php

use App\Services\Webpages\HeroLcpImage;

it('builds a width srcset from existing conversions only', function () {
    $srcset = HeroLcpImage::srcset([
        'small' => 'https://cdn.test/small.webp',
        'medium' => 'https://cdn.test/medium.webp',
        'large' => 'https://cdn.test/large.webp',
        'xlarge' => 'https://cdn.test/xlarge.webp',
    ]);

    expect($srcset)->toBe(
        'https://cdn.test/small.webp 320w, https://cdn.test/medium.webp 640w, https://cdn.test/large.webp 1024w, https://cdn.test/xlarge.webp 1920w'
    );
});

it('prefers the 1024 large conversion for the mobile preload', function () {
    $mobile = HeroLcpImage::mobilePreload([
        'small' => 'https://cdn.test/small.webp',
        'medium' => 'https://cdn.test/medium.webp',
        'large' => 'https://cdn.test/large.webp',
        'xlarge' => 'https://cdn.test/xlarge.webp',
    ], 'https://cdn.test/original.webp');

    expect($mobile)->toBe('https://cdn.test/large.webp');
});

it('falls back through medium then small then original when large is missing', function () {
    expect(HeroLcpImage::mobilePreload([
        'medium' => 'https://cdn.test/medium.webp',
    ], 'https://cdn.test/original.webp'))->toBe('https://cdn.test/medium.webp');

    expect(HeroLcpImage::mobilePreload([
        'small' => 'https://cdn.test/small.webp',
    ], 'https://cdn.test/original.webp'))->toBe('https://cdn.test/small.webp');

    expect(HeroLcpImage::mobilePreload([], 'https://cdn.test/original.webp'))
        ->toBe('https://cdn.test/original.webp');
});

it('uses xlarge for desktop preload and original when xlarge is missing', function () {
    expect(HeroLcpImage::desktopPreload([
        'xlarge' => 'https://cdn.test/xlarge.webp',
    ], 'https://cdn.test/original.webp'))->toBe('https://cdn.test/xlarge.webp');

    expect(HeroLcpImage::desktopPreload([], 'https://cdn.test/original.webp'))
        ->toBe('https://cdn.test/original.webp');
});

it('emits one preload without media when mobile and desktop urls match', function () {
    expect(HeroLcpImage::preloads(
        'https://cdn.test/same.webp',
        'https://cdn.test/same.webp',
    ))->toBe([
        ['href' => 'https://cdn.test/same.webp'],
    ]);
});

it('emits media-scoped preloads when mobile and desktop urls differ', function () {
    expect(HeroLcpImage::preloads(
        'https://cdn.test/large.webp',
        'https://cdn.test/xlarge.webp',
    ))->toBe([
        ['href' => 'https://cdn.test/large.webp', 'media' => '(max-width: 767px)'],
        ['href' => 'https://cdn.test/xlarge.webp', 'media' => '(min-width: 768px)'],
    ]);
});
