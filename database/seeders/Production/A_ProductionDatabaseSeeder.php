<?php

namespace Database\Seeders\Production;

use Database\Seeders\Production\Auth\AdminSeeder;
use Database\Seeders\Production\Auth\PartnerSeeder;
use Database\Seeders\Production\Auth\RolesAndPermissionsSeeder;
use Database\Seeders\Production\Auth\UserSeeder;
use Database\Seeders\Production\Blog\BlogCommentSeeder;
use Database\Seeders\Production\Blog\BlogSeeder;
use Database\Seeders\Production\Blog\BlogViewSeeder;
use Database\Seeders\Production\Cab\BookingEnquirySeeder;
use Database\Seeders\Production\Cab\CabCitySeeder;
use Database\Seeders\Production\Cab\CabRouteSeeder;
use Database\Seeders\Production\Cab\FareEstimateSeeder;
use Database\Seeders\Production\Cab\VehicleSeeder;
use Database\Seeders\Production\Common\MediaSeeder;
use Database\Seeders\Production\Common\NotificationSeeder;
use Database\Seeders\Production\Common\StateSeeder;
use Database\Seeders\Production\Dashboard\SettingSeeder;
use Database\Seeders\Production\Pricing\PricingCategorySeeder;
use Database\Seeders\Production\Pricing\PricingOrderSeeder;
use Database\Seeders\Production\Pricing\PricingPlanSeeder;
use Database\Seeders\Production\Pricing\PricingSubCategorySeeder;
use Database\Seeders\Production\Service\ServiceSeeder;
use Database\Seeders\Production\Webpages\DpdpConsentLogSeeder;
use Database\Seeders\Production\Webpages\FaqCategorySeeder;
use Database\Seeders\Production\Webpages\FaqSeeder;
use Database\Seeders\Production\Webpages\GallerySeeder;
use Database\Seeders\Production\Webpages\HeroSliderSeeder;
use Database\Seeders\Production\Webpages\ImportantLinkSeeder;
use Database\Seeders\Production\Webpages\NewsletterSeeder;
use Database\Seeders\Production\Webpages\PageDpdpSeeder;
use Database\Seeders\Production\Webpages\PageSeeder;
use Database\Seeders\Production\Webpages\PortfolioSeeder;
use Database\Seeders\Production\Webpages\TeamSeeder;
use Database\Seeders\Production\Webpages\TestimonialSeeder;
use Database\Seeders\Production\Webpages\UserQuerySeeder;
use Database\Seeders\Production\Webpages\UserQueryStatusSeeder;
use Illuminate\Database\Seeder;

class A_ProductionDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(StateSeeder::class);
        $this->call(NotificationSeeder::class);
        $this->call(MediaSeeder::class);
        $this->call(NewsletterSeeder::class);
        $this->call(HeroSliderSeeder::class);
        $this->call(PageSeeder::class);
        $this->call(ImportantLinkSeeder::class);
        $this->call(UserQueryStatusSeeder::class);
        $this->call(UserQuerySeeder::class);
        $this->call(PortfolioSeeder::class);
        $this->call(FaqCategorySeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(TeamSeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(GallerySeeder::class);
        $this->call(PageDpdpSeeder::class);
        $this->call(DpdpConsentLogSeeder::class);
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(PartnerSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(BlogSeeder::class);
        $this->call(BlogViewSeeder::class);
        $this->call(BlogCommentSeeder::class);
        $this->call(ServiceSeeder::class);
        $this->call(PricingCategorySeeder::class);
        $this->call(PricingSubCategorySeeder::class);
        $this->call(PricingPlanSeeder::class);
        $this->call(PricingOrderSeeder::class);
        $this->call(CabCitySeeder::class);
        $this->call(VehicleSeeder::class);
        $this->call(CabRouteSeeder::class);
        $this->call(FareEstimateSeeder::class);
        $this->call(BookingEnquirySeeder::class);
    }
}
