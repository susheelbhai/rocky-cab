<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SetApiRenderType
{
    public function handle(Request $request, Closure $next)
    {
        $request->attributes->set('render_type', 'json');

        // Mobile clients often hit a LAN IP; mail links must use APP_URL.
        URL::forceRootUrl(rtrim((string) config('app.url'), '/'));

        return $next($request);
    }
}
