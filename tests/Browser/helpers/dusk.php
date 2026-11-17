<?php

use Facebook\WebDriver\Exception\TimeoutException;
use Illuminate\Support\Collection;
use Laravel\Dusk\Browser;
use PHPUnit\Framework\Assert;

/**
 * Whether a SEVERE console message is noise rather than an app JavaScript error.
 */
function isIgnorableBrowserConsoleError(string $message): bool
{
    if (str_contains($message, 'favicon.ico')) {
        return true;
    }

    // Ignore debugbar asset failures (dev-only tool)
    if (str_contains($message, '_debugbar/assets')) {
        return true;
    }

    // Ignore 404s for static assets (images, fonts, etc.)
    if (str_contains($message, 'Failed to load resource') && (
        str_contains($message, '/images/') ||
        str_contains($message, '.svg') ||
        str_contains($message, '.png') ||
        str_contains($message, '.jpg') ||
        str_contains($message, '.jpeg') ||
        str_contains($message, '.webp') ||
        str_contains($message, '.gif') ||
        str_contains($message, '.woff') ||
        str_contains($message, '.woff2')
    )) {
        return true;
    }

    $fontCdns = [
        'fonts.bunny.net',
        'fonts.googleapis.com',
        'fonts.gstatic.com',
    ];

    foreach ($fontCdns as $host) {
        if (str_contains($message, $host)) {
            return true;
        }
    }

    return false;
}

/**
 * Collect SEVERE-level browser console errors, ignoring non-critical noise.
 */
function getJsErrors(Browser $browser): Collection
{
    $logs = $browser->driver->manage()->getLog('browser');

    return collect($logs)->filter(function ($log) {
        if ($log['level'] !== 'SEVERE') {
            return false;
        }

        return ! isIgnorableBrowserConsoleError($log['message']);
    });
}

/**
 * Whether console errors look like transient Vite chunk load failures.
 */
function hasTransientAssetLoadErrors(Collection $errors): bool
{
    return $errors->contains(function ($log) {
        $message = $log['message'];

        if (! str_contains($message, '/build/assets/')) {
            return false;
        }

        return str_contains($message, 'Failed to load resource')
            || str_contains($message, 'net::ERR_FAILED');
    });
}

/**
 * Assert the browser has no SEVERE-level console errors.
 * Ignores favicon 404s and other non-critical resource loading issues.
 */
function assertNoJsErrors(Browser $browser): void
{
    $errors = getJsErrors($browser);

    if ($errors->isNotEmpty()) {
        $messages = $errors->map(fn ($log) => $log['message'])->implode("\n");
        Assert::fail("JavaScript console errors detected:\n{$messages}");
    }
}

/**
 * Wait for the page to finish rendering (supports both Inertia/React and Blade).
 */
function waitForPageRender(Browser $browser, int $attempt): void
{
    $browser->waitUsing(10, 100, function () use ($browser) {
        return $browser->driver->executeScript(<<<'JS'
            const isReady = document.readyState === 'complete';
            if (!isReady) return false;

            // Inertia/React: check #app has rendered content
            const app = document.getElementById('app');
            if (app && app.children.length > 0 && app.innerHTML.length > 100) {
                return true;
            }

            // Blade: check body has meaningful content (no #app or empty #app)
            const body = document.body;
            if (body && body.innerHTML.length > 200) {
                return true;
            }

            return false;
        JS);
    }, "Page did not finish rendering within 10 seconds (attempt {$attempt}).");
}

/**
 * Visit a page and wait for Inertia/React to finish rendering,
 * then assert no JS errors. Much faster than pause(3000).
 */
function visitAndAssertNoJsErrors(Browser $browser, string $url): void
{
    $lastMessages = '';

    for ($visitAttempt = 1; $visitAttempt <= 2; $visitAttempt++) {
        $rendered = false;

        for ($renderAttempt = 1; $renderAttempt <= 2; $renderAttempt++) {
            $browser->visit($url);

            try {
                waitForPageRender($browser, $renderAttempt);
                $rendered = true;
                break;
            } catch (TimeoutException $e) {
                // Check if JS errors caused the render failure
                $jsErrors = getJsErrors($browser);
                if ($jsErrors->isNotEmpty()) {
                    $messages = $jsErrors->map(fn ($log) => $log['message'])->implode("\n");
                    Assert::fail("Page failed to render due to JavaScript errors:\n{$messages}");
                }

                if ($renderAttempt === 2) {
                    throw $e;
                }
            }
        }

        if (! $rendered) {
            continue;
        }

        // Buffer for async error handlers (API callbacks, deferred props, setTimeout)
        $browser->pause(500);

        $errors = getJsErrors($browser);

        if ($errors->isEmpty()) {
            return;
        }

        $lastMessages = $errors->map(fn ($log) => $log['message'])->implode("\n");

        if ($visitAttempt === 1 && hasTransientAssetLoadErrors($errors)) {
            continue;
        }

        Assert::fail("JavaScript console errors detected:\n{$lastMessages}");
    }

    if ($lastMessages !== '') {
        Assert::fail("JavaScript console errors detected:\n{$lastMessages}");
    }
}
