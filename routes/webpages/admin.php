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
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', HandleInertiaRequests::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notification.index');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notification.mark-all-read');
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
            Route::resource('/role', RoleController::class);
            Route::resource('/permission', PermissionController::class);
        });
        if (config('subfeatures_webpages.hero_slider.admin', true)) {
            Route::resource('/hero-slider', HeroSliderController::class);
        }
        if (config('subfeatures_webpages.user_query.admin', true)) {
            Route::get('/userQuery/export', [UserQueryController::class, 'export'])->name('userQuery.export');
            Route::resource('/userQuery', UserQueryController::class)->only(['index', 'show', 'update']);
        }
        if (config('subfeatures_webpages.important_links.admin', true)) {
            Route::resource('/important_links', ImportantLinkController::class);
        }
        if (config('subfeatures_webpages.team.admin', true)) {
            Route::resource('/team', TeamController::class);
        }
        if (config('subfeatures_webpages.testimonial.admin', true)) {
            Route::resource('/testimonial', TestimonialController::class);
        }
        if (config('subfeatures_webpages.portfolio.admin', true)) {
            Route::resource('/portfolio', PortfolioController::class);
        }
        if (config('subfeatures_webpages.faq.admin', true)) {
            Route::resource('/faq', FaqController::class);
        }
        if (config('subfeatures_webpages.newsletter.admin', true)) {
            Route::get('/newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
            Route::get('/newsletter/export', [NewsletterController::class, 'export'])->name('newsletter.export');
        }
        if (config('subfeatures_webpages.gallery.admin', true)) {
            Route::resource('/gallery', GalleryController::class);
        }
        if (config('subfeatures_webpages.marquee.admin', true)) {
            Route::resource('/marquee', MarqueeController::class)->except(['show']);
        }
    });
});
