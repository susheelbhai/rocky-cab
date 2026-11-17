<?php

it('includes core static page URLs in sitemap', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertSuccessful();
    expect($response->headers->get('Content-Type'))->toContain('xml');

    $body = $response->getContent();
    expect($body)->not->toBeEmpty()
        ->and($body)->toContain(route('home'))
        ->and($body)->toContain(route('about'))
        ->and($body)->toContain(route('contact'))
        ->and($body)->toContain(route('privacy'))
        ->and($body)->toContain(route('tnc'))
        ->and($body)->toContain(route('refund'))
        ->and($body)->toContain(route('faq'));
});
