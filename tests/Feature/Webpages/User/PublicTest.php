<?php

use App\Events\Webpages\ContactFormSubmitted;
use App\Models\Webpages\Faq;
use App\Models\Webpages\FaqCategory;
use App\Models\Webpages\PageAbout;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PageHome;
use App\Models\Webpages\PagePrivacy;
use App\Models\Webpages\PageRefund;
use App\Models\Webpages\PageTnc;
use App\Models\Webpages\UserQueryStatus;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    PageHome::unguarded(function () {
        PageHome::create(['id' => 1]);
    });

    PageAbout::unguarded(function () {
        PageAbout::create([]);
    });

    PageContact::unguarded(function () {
        PageContact::create(['id' => 1]);
    });

    PagePrivacy::unguarded(function () {
        PagePrivacy::create(['id' => 1]);
    });

    PageTnc::unguarded(function () {
        PageTnc::create(['id' => 1]);
    });

    PageRefund::unguarded(function () {
        PageRefund::create(['id' => 1]);
    });

    $this->faqCategoryId = FaqCategory::query()->insertGetId([
        'title' => 'Test Category',
        'is_active' => true,
    ]);

    Faq::unguarded(function () {
        Faq::create([
            'faq_category_id' => $this->faqCategoryId,
            'question' => 'Test question',
            'answer' => 'Test answer',
            'is_active' => true,
        ]);
    });

    UserQueryStatus::query()->insert([
        'id' => 1,
        'name' => 'New',
    ]);
});

test('public pages are reachable', function (string $method, string $route, ?string $parameterKey) {
    $url = str_starts_with($route, '/')
        ? $route
        : route($route, [], false);

    $response = $this->call($method, $url);

    $response->assertOk();
})->with('userPublicGetRoutes');

test('public forms can be submitted', function (string $method, string $route, ?string $payloadKey) {
    Event::fake([
        ContactFormSubmitted::class,
    ]);

    $payload = match ($payloadKey) {
        'contact' => [
            'name' => 'Test User',
            'email' => 'test.user@example.com',
            'phone' => '1234567890',
            'subject' => 'Question',
            'message' => 'Hello',
        ],
        'newsletter' => [
            'email' => 'test.user@example.com',
        ],
        default => [],
    };

    $url = str_starts_with($route, '/')
        ? $route
        : route($route, [], false);

    $response = $this->call($method, $url, $payload);

    $response->assertStatus(302);
    $response->assertSessionHasNoErrors();
})->with('userPublicPostRoutes');

dataset('userPublicGetRoutes', [
    ['GET', '/', null],
    ['GET', 'about', null],
    ['GET', 'contact', null],
    ['GET', 'privacy', null],
    ['GET', 'tnc', null],
    ['GET', 'refund', null],
    ['GET', 'faq', null],
]);

dataset('userPublicPostRoutes', [
    ['POST', '/contact', 'contact'],
    ['POST', 'newsletter', 'newsletter'],
]);
