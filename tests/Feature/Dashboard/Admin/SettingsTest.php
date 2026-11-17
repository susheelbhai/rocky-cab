<?php

use App\Models\Auth\Admin;
use App\Models\Dashboard\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = Admin::unguarded(function () {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin.settings@example.com',
            'phone' => '9000000801',
            'password' => 'password',
        ]);
    });

    Setting::unguarded(function () {
        Setting::create(['id' => 1]);
    });
});

test('admin can view settings pages', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.settings.general'))
        ->assertOk();
});

test('admin can update general settings', function () {
    $payload = [
        'app_name' => 'Test App',
        'phone' => '1234567890',
        'whatsapp' => '1234567890',
    ];

    $this->actingAs($this->admin, 'admin')
        ->patch('/admin/setting/general', $payload)
        ->assertRedirect(route('admin.dashboard'));

    $this->assertDatabaseHas('settings', [
        'id' => 1,
        'app_name' => 'Test App',
    ]);
});

test('updating general settings clears shared settings cache', function () {
    Cache::put('shared_settings', [
        'id' => 1,
        'app_name' => 'Stale App',
        'square_dark_logo' => 'http://127.0.0.1:8000/storage/internal_media/setting/1/dark_square.svg',
    ], 300);

    $this->actingAs($this->admin, 'admin')
        ->patch('/admin/setting/general', [
            'app_name' => 'Fresh App',
            'phone' => '1234567890',
            'whatsapp' => '1234567890',
        ])
        ->assertRedirect(route('admin.dashboard'));

    expect(Cache::get('shared_settings'))->toBeNull();
});

test('admin can upload svg logos without conversions', function () {
    Storage::fake('internal_media');

    $originalPublicPath = public_path();
    $tempPublic = sys_get_temp_dir().'/test-public-'.uniqid();
    mkdir($tempPublic, 0755, true);
    app()->usePublicPath($tempPublic);

    try {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><rect width="10" height="10" fill="black"/></svg>';

        $payload = [
            'app_name' => 'Test App',
            'phone' => '1234567890',
            'whatsapp' => '1234567890',
            'square_dark_logo' => UploadedFile::fake()->createWithContent('square.svg', $svg),
            'square_light_logo' => UploadedFile::fake()->createWithContent('square-light.svg', $svg),
            'dark_logo' => UploadedFile::fake()->createWithContent('logo.svg', $svg),
            'light_logo' => UploadedFile::fake()->createWithContent('logo-light.svg', $svg),
        ];

        $this->actingAs($this->admin, 'admin')
            ->patch('/admin/setting/general', $payload)
            ->assertRedirect(route('admin.dashboard'));

        expect(file_get_contents($tempPublic.'/favicon.svg'))->toContain('<svg');
        expect(file_get_contents($tempPublic.'/logo.svg'))->toContain('<svg');
        expect(file_get_contents($tempPublic.'/apple-touch-icon.png'))->toStartWith("\x89PNG");
        expect(file_get_contents($tempPublic.'/favicon.ico'))->toStartWith("\x00\x00\x01\x00");
    } finally {
        app()->usePublicPath($originalPublicPath);
        foreach (glob($tempPublic.'/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($tempPublic);
    }
});

test('favicon writer rasterizes svg from an extensionless temp path', function () {
    if (! extension_loaded('imagick')) {
        $this->markTestSkipped('Imagick is required for SVG favicon rasterization.');
    }

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"><rect width="10" height="10" fill="black"/></svg>';
    $extensionlessSource = sys_get_temp_dir().DIRECTORY_SEPARATOR.'php'.uniqid('', true);
    $tempPublic = sys_get_temp_dir().DIRECTORY_SEPARATOR.'test-public-'.uniqid('', true);
    mkdir($tempPublic, 0755, true);
    file_put_contents($extensionlessSource, $svg);

    try {
        app(App\Support\PublicFaviconWriter::class)->write($extensionlessSource, 'svg', $tempPublic);

        expect(file_get_contents($tempPublic.'/favicon.svg'))->toContain('<svg');
        expect(file_get_contents($tempPublic.'/apple-touch-icon.png'))->toStartWith("\x89PNG");
        expect(file_get_contents($tempPublic.'/favicon.ico'))->toStartWith("\x00\x00\x01\x00");
    } finally {
        if (is_file($extensionlessSource)) {
            unlink($extensionlessSource);
        }
        foreach (glob($tempPublic.'/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($tempPublic);
    }
});

test('favicon writer rasterizes utf16 css-class svg with brand colors', function () {
    if (! extension_loaded('imagick')) {
        $this->markTestSkipped('Imagick is required for SVG favicon rasterization.');
    }

    $utf8Svg = <<<'SVG'
<?xml version="1.0" encoding="UTF-16"?>
<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
  <defs>
    <style type="text/css">
      <![CDATA[
        .fil0 {fill:#ED1C24}
        .fil1 {fill:#2E3192}
      ]]>
    </style>
  </defs>
  <rect class="fil0" x="0" y="0" width="50" height="100"/>
  <rect class="fil1" x="50" y="0" width="50" height="100"/>
</svg>
SVG;

    $utf16Svg = "\xFF\xFE".mb_convert_encoding($utf8Svg, 'UTF-16LE', 'UTF-8');
    $source = sys_get_temp_dir().DIRECTORY_SEPARATOR.'php'.uniqid('', true);
    $tempPublic = sys_get_temp_dir().DIRECTORY_SEPARATOR.'test-public-'.uniqid('', true);
    mkdir($tempPublic, 0755, true);
    file_put_contents($source, $utf16Svg);

    try {
        app(App\Support\PublicFaviconWriter::class)->write($source, 'svg', $tempPublic);

        $savedSvg = file_get_contents($tempPublic.'/favicon.svg');
        expect($savedSvg)->toContain('<svg');
        expect($savedSvg)->not->toStartWith("\xFF\xFE");
        expect(file_get_contents($tempPublic.'/apple-touch-icon.png'))->toStartWith("\x89PNG");
        expect(file_get_contents($tempPublic.'/favicon.ico'))->toStartWith("\x00\x00\x01\x00");

        $image = imagecreatefrompng($tempPublic.'/apple-touch-icon.png');
        expect($image)->not->toBeFalse();

        $left = imagecolorat($image, 40, 80);
        $right = imagecolorat($image, 120, 80);
        $leftRgb = [($left >> 16) & 0xFF, ($left >> 8) & 0xFF, $left & 0xFF];
        $rightRgb = [($right >> 16) & 0xFF, ($right >> 8) & 0xFF, $right & 0xFF];

        // #ED1C24 red half
        expect($leftRgb[0])->toBeGreaterThan(200);
        expect($leftRgb[1])->toBeLessThan(80);
        expect($leftRgb[2])->toBeLessThan(80);

        // #2E3192 blue half
        expect($rightRgb[2])->toBeGreaterThan(120);
        expect($rightRgb[0])->toBeLessThan(100);
    } finally {
        if (is_file($source)) {
            unlink($source);
        }
        foreach (glob($tempPublic.'/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($tempPublic);
    }
});

test('uploading a raster square logo updates favicon svg png and ico', function () {
    Storage::fake('internal_media');

    $originalPublicPath = public_path();
    $tempPublic = sys_get_temp_dir().'/test-public-'.uniqid();
    mkdir($tempPublic, 0755, true);
    app()->usePublicPath($tempPublic);

    try {
        $this->actingAs($this->admin, 'admin')
            ->patch('/admin/setting/general', [
                'app_name' => 'Test App',
                'phone' => '1234567890',
                'whatsapp' => '1234567890',
                'square_dark_logo' => UploadedFile::fake()->image('square.png', 200, 200),
            ])
            ->assertRedirect(route('admin.dashboard'));

        expect(file_get_contents($tempPublic.'/favicon.svg'))->toContain('<svg');
        expect(file_get_contents($tempPublic.'/apple-touch-icon.png'))->toStartWith("\x89PNG");
        expect(file_get_contents($tempPublic.'/favicon.ico'))->toStartWith("\x00\x00\x01\x00");
    } finally {
        app()->usePublicPath($originalPublicPath);
        foreach (glob($tempPublic.'/*') ?: [] as $file) {
            unlink($file);
        }
        rmdir($tempPublic);
    }
});

test('admin can save working hours and it reaches shared config', function () {
    $this->actingAs($this->admin, 'admin')
        ->patch('/admin/setting/general', [
            'app_name' => 'Test App',
            'phone' => '+91 98765-43210',
            'phone2' => '',
            'whatsapp' => '9876543210',
            'working_hours' => 'Open 24 hours, 7 days a week',
        ])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertDatabaseHas('settings', [
        'id' => 1,
        'working_hours' => 'Open 24 hours, 7 days a week',
    ]);

    $this->get('/');

    expect(config('app.working_hours'))->toBe('Open 24 hours, 7 days a week');
});

test('general settings reject malformed phone numbers', function () {
    $this->actingAs($this->admin, 'admin')
        ->patch('/admin/setting/general', [
            'app_name' => 'Test App',
            'phone' => 'abc123',
            'phone2' => '12',
            'whatsapp' => '98765x43210',
        ])
        ->assertSessionHasErrors(['phone', 'phone2', 'whatsapp']);
});
