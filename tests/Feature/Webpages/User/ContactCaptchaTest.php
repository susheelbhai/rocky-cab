<?php

use App\Events\Webpages\ContactFormSubmitted;
use App\Models\Webpages\UserQuery;
use App\Models\Webpages\UserQueryStatus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;

const CONTACT_CAPTCHA_SITEVERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

beforeEach(function () {
    Event::fake([ContactFormSubmitted::class]);

    UserQueryStatus::query()->insert([
        'id' => 1,
        'name' => 'New',
    ]);

    $this->payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'phone' => '9999999999',
        'subject' => 'Hello',
        'message' => 'Message body',
    ];
});

function enableContactCaptcha(string $version = 'v2'): void
{
    config([
        'setting.enable_captcha' => 1,
        'setting.captcha_version' => $version,
        'setting.captcha_v3_threshold' => 0.5,
        "setting.google_captcha_{$version}_key" => 'site-key',
        "setting.google_captcha_{$version}_secret" => 'secret-key',
    ]);
}

test('contact form submits without a token when captcha is disabled', function () {
    config(['setting.enable_captcha' => 0]);
    Http::fake();

    $this->post('/contact', $this->payload)->assertSessionHasNoErrors();

    expect(UserQuery::query()->count())->toBe(1);
    Http::assertNothingSent();
});

test('captcha stays off when enabled without keys', function () {
    config([
        'setting.enable_captcha' => 1,
        'setting.captcha_version' => 'v2',
        'setting.google_captcha_v2_key' => null,
        'setting.google_captcha_v2_secret' => null,
    ]);

    $this->post('/contact', $this->payload)->assertSessionHasNoErrors();

    expect(UserQuery::query()->count())->toBe(1);
});

test('contact form requires a captcha token when captcha is enabled', function () {
    enableContactCaptcha();
    Http::fake();

    $this->post('/contact', $this->payload)->assertSessionHasErrors('g-recaptcha-response');

    expect(UserQuery::query()->count())->toBe(0);
    Http::assertNothingSent();
});

test('contact form rejects a token google does not accept', function () {
    enableContactCaptcha();
    Http::fake([CONTACT_CAPTCHA_SITEVERIFY_URL => Http::response(['success' => false])]);

    $this->post('/contact', [...$this->payload, 'g-recaptcha-response' => 'bad-token'])
        ->assertSessionHasErrors('g-recaptcha-response');

    expect(UserQuery::query()->count())->toBe(0);
});

test('contact form accepts a valid v2 token', function () {
    enableContactCaptcha();
    Http::fake([CONTACT_CAPTCHA_SITEVERIFY_URL => Http::response(['success' => true])]);

    $this->post('/contact', [...$this->payload, 'g-recaptcha-response' => 'good-token'])
        ->assertSessionHasNoErrors();

    expect(UserQuery::query()->count())->toBe(1);
    Http::assertSent(fn ($request) => $request['secret'] === 'secret-key' && $request['response'] === 'good-token');
});

test('contact form rejects a v3 token scoring below the threshold', function () {
    enableContactCaptcha('v3');
    Http::fake([CONTACT_CAPTCHA_SITEVERIFY_URL => Http::response(['success' => true, 'score' => 0.2])]);

    $this->post('/contact', [...$this->payload, 'g-recaptcha-response' => 'low-score'])
        ->assertSessionHasErrors('g-recaptcha-response');

    expect(UserQuery::query()->count())->toBe(0);
});

test('contact form accepts a v3 token scoring above the threshold', function () {
    enableContactCaptcha('v3');
    Http::fake([CONTACT_CAPTCHA_SITEVERIFY_URL => Http::response(['success' => true, 'score' => 0.9])]);

    $this->post('/contact', [...$this->payload, 'g-recaptcha-response' => 'high-score'])
        ->assertSessionHasNoErrors();

    expect(UserQuery::query()->count())->toBe(1);
});

test('captcha is not verified with google while other fields are invalid', function () {
    enableContactCaptcha();
    Http::fake();

    $this->post('/contact', ['g-recaptcha-response' => 'unused-token'])
        ->assertSessionHasErrors(['name', 'email']);

    Http::assertNothingSent();
});

test('api contact endpoint also requires a captcha token', function () {
    enableContactCaptcha();
    Http::fake();

    $this->postJson('/api/v1/user/contact', $this->payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('g-recaptcha-response');
});

test('shared captcha config never exposes the secret', function () {
    enableContactCaptcha();

    expect(\App\Support\Recaptcha::frontendConfig())->toBe([
        'enabled' => true,
        'version' => 'v2',
        'siteKey' => 'site-key',
    ]);
});
