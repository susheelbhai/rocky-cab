<?php

use App\Http\Controllers\Common\User\EmailImageController;
use App\Http\Controllers\LlmsController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\ShareDataMiddleware;
use Illuminate\Support\Facades\Route;

// Comment this line out after launch to remove the coming-soon gate.
require __DIR__.'/coming_soon.php';

Route::get('/link-storage', function () {
    $target = storage_path('app/public');
    $link = public_path('storage');

    if (file_exists($link)) {
        return "The link already exists: $link";
    }

    symlink($target, $link);

    return "Symlink created successfully: $target -> $link";
});

Route::get('/contact/email-image', EmailImageController::class)->name('public.email.svg');
Route::get('/contact/email.svg', EmailImageController::class);

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/llms.txt', LlmsController::class)->name('llms');

// Dev-only mock message inbox (Email/SMS/WhatsApp). Self-guards to non-production.
require __DIR__.'/mock_message.php';

Route::middleware([ShareDataMiddleware::class])->group(function () {
    // Added by basekit:publish
    require __DIR__.'/common/admin.php';
    require __DIR__.'/common/partner.php';
    require __DIR__.'/common/user.php';
    require __DIR__.'/webpages/admin.php';
    require __DIR__.'/webpages/user.php';
    require __DIR__.'/auth/admin.php';
    // require __DIR__.'/auth/user.php';
    require __DIR__.'/auth/partner.php';
    require __DIR__.'/dashboard/admin.php';
    require __DIR__.'/dashboard/user.php';
    require __DIR__.'/dashboard/partner.php';
    require __DIR__.'/blog/admin.php';
    // require __DIR__.'/blog/user.php';
    require __DIR__.'/service/admin.php';
    // require __DIR__.'/service/user.php';
    require __DIR__.'/pricing/admin.php';
    require __DIR__.'/pricing/user.php';
    require __DIR__.'/cab/user.php';
    require __DIR__.'/cab/admin.php';
});
