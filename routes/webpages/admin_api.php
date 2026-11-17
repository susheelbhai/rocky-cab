<?php

use App\Http\Controllers\Webpages\Admin\DpdpConsentController;
use App\Http\Controllers\Webpages\Admin\FaqController;
use App\Http\Controllers\Webpages\Admin\GalleryController;
use App\Http\Controllers\Webpages\Admin\HeroSliderController;
use App\Http\Controllers\Webpages\Admin\ImportantLinkController;
use App\Http\Controllers\Webpages\Admin\MarqueeController;
use App\Http\Controllers\Webpages\Admin\NewsletterController;
use App\Http\Controllers\Webpages\Admin\NotificationController;
use App\Http\Controllers\Webpages\Admin\PagesController;
use App\Http\Controllers\Webpages\Admin\PermissionController;
use App\Http\Controllers\Webpages\Admin\PortfolioController;
use App\Http\Controllers\Webpages\Admin\RoleController;
use App\Http\Controllers\Webpages\Admin\SettingController;
use App\Http\Controllers\Webpages\Admin\TeamController;
use App\Http\Controllers\Webpages\Admin\TestimonialController;
use App\Http\Controllers\Webpages\Admin\UserQueryController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('api.admin.')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notification.unread-count');
    Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notification.unread');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
    Route::get('/notification/{id}', [NotificationController::class, 'show'])->name('notification.show');

    Route::name('settings.')->controller(SettingController::class)->prefix('setting')->group(function () {
        Route::get('/general', 'generalSettings')->name('general');
        Route::patch('/general', 'generalSettingsUpdate');
    });

    Route::name('pages.')->controller(PagesController::class)->prefix('pages')->group(function () {
        Route::get('/authPage', 'authPage')->name('authPage');
        Route::patch('/authPage', 'updateAuthPage')->name('updateAuthPage');
        Route::get('/homePage', 'homePage')->name('homePage');
        Route::patch('/homePage', 'updateHomePage')->name('updateHomePage');
        Route::get('/aboutPage', 'aboutPage')->name('aboutPage');
        Route::patch('/aboutPage', 'updateAboutPage')->name('updateAboutPage');
        Route::get('/contactPage', 'contactPage')->name('contactPage');
        Route::patch('/contactPage', 'updateContactPage')->name('updateContactPage');
        Route::get('/tncPage', 'tncPage')->name('tncPage');
        Route::patch('/tncPage', 'updateTncPage')->name('updateTncPage');
        Route::get('/privacyPage', 'privacyPage')->name('privacyPage');
        Route::patch('/privacyPage', 'updatePrivacyPage')->name('updatePrivacyPage');
        Route::get('/refundPage', 'refundPage')->name('refundPage');
        Route::patch('/refundPage', 'updateRefundPage')->name('updateRefundPage');
    });
    Route::name('pages.')->prefix('pages')->group(function () {
        Route::get('/dpdpPage', [DpdpConsentController::class, 'edit'])->name('dpdpPage');
        Route::patch('/dpdpPage', [DpdpConsentController::class, 'update'])->name('updateDpdpPage');
    });

    Route::middleware('role:Super Admin')->group(function () {
        Route::resource('/role', RoleController::class)->except(['create', 'edit']);
        Route::resource('/permission', PermissionController::class)->except(['create', 'edit']);
    });

    Route::resource('/hero-slider', HeroSliderController::class)->except(['create', 'edit']);
    Route::get('/userQuery/export', [UserQueryController::class, 'export'])->name('userQuery.export');
    Route::resource('/userQuery', UserQueryController::class)->only(['index', 'show', 'update']);
    Route::resource('/important_links', ImportantLinkController::class)->except(['create', 'edit']);
    Route::resource('/team', TeamController::class)->except(['create', 'edit']);
    Route::resource('/testimonial', TestimonialController::class)->except(['create', 'edit']);
    Route::resource('/portfolio', PortfolioController::class)->except(['create', 'edit']);
    Route::resource('/faq', FaqController::class)->except(['create', 'edit']);
    Route::get('/newsletter/export', [NewsletterController::class, 'export'])->name('newsletter.export');
    Route::get('/newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
    Route::resource('/gallery', GalleryController::class)->except(['create', 'edit']);
    Route::resource('/marquee', MarqueeController::class)->except(['show', 'create', 'edit']);
});
