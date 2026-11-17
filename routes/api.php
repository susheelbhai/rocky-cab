<?php

use App\Http\Middleware\ApiExceptionHandler;
use App\Http\Middleware\SetApiRenderType;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;

Route::middleware([ApiExceptionHandler::class, SetApiRenderType::class, SubstituteBindings::class])->prefix('api/v1')->group(function () {
    require __DIR__.'/common/lookup_api.php';
    require __DIR__.'/common/admin_api.php';
    require __DIR__.'/common/partner_api.php';
    require __DIR__.'/common/user_api.php';
    require __DIR__.'/webpages/admin_api.php';
    require __DIR__.'/webpages/user_api.php';
    require __DIR__.'/auth/admin_api.php';
    require __DIR__.'/auth/user_api.php';
    require __DIR__.'/auth/partner_api.php';
    require __DIR__.'/dashboard/admin_api.php';
    require __DIR__.'/dashboard/user_api.php';
    require __DIR__.'/dashboard/partner_api.php';
    require __DIR__.'/blog/admin_api.php';
    require __DIR__.'/blog/user_api.php';
    require __DIR__.'/service/admin_api.php';
    require __DIR__.'/service/user_api.php';
    require __DIR__.'/pricing/admin_api.php';
    require __DIR__.'/pricing/user_api.php';
    require __DIR__.'/cab/admin_api.php';
    require __DIR__.'/cab/user_api.php';
});
