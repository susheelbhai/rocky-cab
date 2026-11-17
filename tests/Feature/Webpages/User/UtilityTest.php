<?php

test('storage link route responds', function () {
    if (PHP_OS_FAMILY === 'Windows') {
        $this->markTestSkipped('Symlink creation is skipped on Windows.');
    }

    $response = $this->get('/link-storage');

    $response->assertOk();
    $response->assertSee('link', false);
});
