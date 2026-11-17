<?php

use App\Models\Webpages\HeroSlider;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the hero img with srcset, sizes, async decode, and no fetchpriority', function () {
    $html = view('features.webpages.user.home.hero._background_img', [
        'slide' => [
            'background_image' => 'https://cdn.test/original.webp',
            'background_image_srcset' => 'https://cdn.test/large.webp 1024w, https://cdn.test/xlarge.webp 1920w',
            'background_image_sizes' => '100vw',
        ],
        'isLcp' => true,
    ])->render();

    expect($html)
        ->toContain('srcset="https://cdn.test/large.webp 1024w, https://cdn.test/xlarge.webp 1920w"')
        ->toContain('sizes="100vw"')
        ->toContain('decoding="async"')
        ->toContain('loading="eager"')
        ->not->toContain('fetchpriority');
});

it('exposes hero srcset fields and lcp preloads on the home page', function () {
    HeroSlider::factory()->create([
        'is_active' => 1,
        'heading' => 'LCP hero',
        'sort_order' => 1,
    ]);

    $this->withoutVite()
        ->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('webpages/user/home/index')
            ->has('heroSliders.0.background_image_srcset')
            ->has('heroSliders.0.background_image_converted')
            ->where('heroSliders.0.background_image_sizes', '100vw')
            ->has('heroLcpPreloads')
            ->has('heroFallbackSrcset')
        );
});
