<?php

use App\Models\Webpages\PageAbout;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PageHome;
use App\Models\Webpages\PagePrivacy;
use App\Models\Webpages\PageRefund;
use App\Models\Webpages\PageTnc;

test('home page renders successfully', function () {
    PageHome::unguarded(fn () => PageHome::create([]));

    $this->get(route('home'))
        ->assertOk();
});

test('about page renders successfully', function () {
    PageAbout::unguarded(fn () => PageAbout::create([]));

    $this->get(route('about'))
        ->assertOk();
});

test('contact page renders successfully', function () {
    PageContact::unguarded(fn () => PageContact::create([]));

    $this->get(route('contact'))
        ->assertOk();
});

test('privacy page renders successfully', function () {
    PagePrivacy::unguarded(fn () => PagePrivacy::create([]));

    $this->get(route('privacy'))
        ->assertOk();
});

test('tnc page renders successfully', function () {
    PageTnc::unguarded(fn () => PageTnc::create([]));

    $this->get(route('tnc'))
        ->assertOk();
});

test('refund page renders successfully', function () {
    PageRefund::unguarded(fn () => PageRefund::create([]));

    $this->get(route('refund'))
        ->assertOk();
});

test('faq page renders successfully', function () {
    $this->get(route('faq'))
        ->assertOk();
});
