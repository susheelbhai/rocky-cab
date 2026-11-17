<?php

test('llms.txt is served as plain text with the app name', function () {
    $response = $this->get('/llms.txt');

    $response->assertSuccessful();
    expect($response->headers->get('Content-Type'))->toContain('text/plain');

    $body = $response->getContent();
    expect($body)->toContain('# '.config('app.name'));
    expect($body)->toContain('## Pages');
    expect($body)->toContain(route('home'));
});
