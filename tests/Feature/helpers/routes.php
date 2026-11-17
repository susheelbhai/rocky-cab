<?php

use Illuminate\Support\Facades\Route;

/**
 * Skip the current test when a named route was not published (e.g. slim ecom common).
 */
function skipUnlessNamedRoute(string $name, string $message = 'Route is not published in this application.'): void
{
    if (! Route::has($name)) {
        test()->markTestSkipped($message);
    }
}
