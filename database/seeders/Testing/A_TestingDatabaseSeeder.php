<?php

namespace Database\Seeders\Testing;

use Database\Seeders\Testing\Auth\AdminSeeder;
use Database\Seeders\Testing\Auth\PartnerSeeder;
use Database\Seeders\Testing\Auth\RolesAndPermissionsSeeder;
use Database\Seeders\Testing\Auth\UserSeeder;
use Database\Seeders\Testing\Blog\BlogCommentSeeder;
use Database\Seeders\Testing\Blog\BlogSeeder;
use Database\Seeders\Testing\Blog\BlogViewSeeder;
use Database\Seeders\Testing\Cab\BookingEnquirySeeder;
use Database\Seeders\Testing\Cab\CabCitySeeder;
use Database\Seeders\Testing\Cab\CabRouteSeeder;
use Database\Seeders\Testing\Cab\FareEstimateSeeder;
use Database\Seeders\Testing\Cab\VehicleSeeder;
use Database\Seeders\Testing\Common\MediaSeeder;
use Database\Seeders\Testing\Common\NotificationSeeder;
use Database\Seeders\Testing\Common\StateSeeder;
use Database\Seeders\Testing\Dashboard\SettingSeeder;
use Database\Seeders\Testing\Pricing\PricingCategorySeeder;
use Database\Seeders\Testing\Pricing\PricingOrderSeeder;
use Database\Seeders\Testing\Pricing\PricingPlanSeeder;
use Database\Seeders\Testing\Pricing\PricingSubCategorySeeder;
use Database\Seeders\Testing\Service\ServiceSeeder;
use Database\Seeders\Testing\Webpages\DpdpConsentLogSeeder;
use Database\Seeders\Testing\Webpages\FaqCategorySeeder;
use Database\Seeders\Testing\Webpages\FaqSeeder;
use Database\Seeders\Testing\Webpages\GallerySeeder;
use Database\Seeders\Testing\Webpages\HeroSliderSeeder;
use Database\Seeders\Testing\Webpages\ImportantLinkSeeder;
use Database\Seeders\Testing\Webpages\NewsletterSeeder;
use Database\Seeders\Testing\Webpages\PageDpdpSeeder;
use Database\Seeders\Testing\Webpages\PageSeeder;
use Database\Seeders\Testing\Webpages\PortfolioSeeder;
use Database\Seeders\Testing\Webpages\TeamSeeder;
use Database\Seeders\Testing\Webpages\TestimonialSeeder;
use Database\Seeders\Testing\Webpages\UserQuerySeeder;
use Database\Seeders\Testing\Webpages\UserQueryStatusSeeder;
use Illuminate\Database\Seeder;

class A_TestingDatabaseSeeder extends Seeder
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
