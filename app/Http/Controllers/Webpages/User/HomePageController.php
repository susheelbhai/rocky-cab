<?php

namespace App\Http\Controllers\Webpages\User;

use App\Helpers\SvgIcons;
use App\Http\Controllers\Controller;
use App\Models\Service\Service;
use App\Models\Webpages\HeroSlider;
use App\Models\Webpages\Marquee;
use App\Models\Webpages\PageHome;
use App\Models\Webpages\Portfolio;
use App\Models\Webpages\Team;
use App\Models\Webpages\Testimonial;
use App\Services\Webpages\HeroLcpImage;
use App\Support\LocalBusinessAddress;

class HomePageController extends Controller
{
    public function home()
    {
        $homeData = $this->getCachedHomeData();

        $this->seo(
            title: 'Book Outstation & City Cabs Online',
            description: 'Book reliable cabs with '.config('app.name').' for outstation trips, airport transfers and city rides. Transparent fares, verified drivers, 24/7 support.',
            canonical: route('home'),
        );

        return $this->render('webpages/user/home/index', $homeData);
    }

    private function getCachedHomeData(): array
    {
        return $this->buildHomeData();
    }

    private function buildHomeData(): array
    {
        $services = (config('features.service', false) && class_exists(Service::class))
            ? Service::whereIsActive(1)->with('media')->take(6)->get()
            : collect();

        $projects = $this->activeProjectsForHome();

        $team = (config('subfeatures_webpages.team.user', true) && class_exists(Team::class))
            ? Team::whereIsActive(1)->with('media')->get()
            : collect();
        $testimonials = (config('subfeatures_webpages.testimonial.user', true) && class_exists(Testimonial::class))
            ? Testimonial::whereIsActive(1)->with('media')->get()
            : collect();
        $clients = (config('subfeatures_webpages.portfolio.user', true) && class_exists(Portfolio::class))
            ? Portfolio::whereIsActive(1)->with('media')->get()
            : collect();
        $data = class_exists(PageHome::class) ? PageHome::whereId(1)->with('media')->first() : null;

        $heroData = $this->buildHeroData();
        $heroSliders = $this->buildHeroSliders();
        $heroLcpPreloads = $this->buildHeroLcpPreloads($heroSliders, $data);
        $heroFallbackSrcset = $this->buildHeroFallbackSrcset($data);
        $statsData = $this->buildStatsData();
        $whyUsCards = $this->buildWhyUsCards();
        $featureCards = $this->buildFeatureCards();
        $appointmentServices = $this->buildAppointmentServices($services);

        $marqueeData = $this->buildMarqueeData();
        $marqueeSpeed = 30;

        $productCategories = [];
        $featuredProducts = [];
        $bestSellers = [];

        if (config('features.ecommerce', false)) {
            $storefront = app('App\\Services\\Ecommerce\\HomeStorefrontData')->build();
            $productCategories = $storefront['productCategories'];
            $featuredProducts = $storefront['featuredProducts'];
            $bestSellers = $storefront['bestSellers'];
        }

        $cab = config('features.cab', false)
            ? app('App\\Services\\Cab\\HomeCabData')->build()
            : [];

        $structuredData = LocalBusinessAddress::localBusiness(route('home'));

        $homeSubfeatures = [
            'newsletter' => config('subfeatures_webpages.newsletter.user', true),
        ];

        $homeSections = config('versionSwitcher.home', []);
        $serviceSubtitle = config('app.service_subtitle', 'Tailored solutions designed around your needs.');

        return compact('cab', 'structuredData', 'services', 'projects', 'testimonials', 'team', 'clients', 'data', 'heroData', 'heroSliders', 'heroLcpPreloads', 'heroFallbackSrcset', 'statsData', 'whyUsCards', 'featureCards', 'appointmentServices', 'marqueeData', 'marqueeSpeed', 'productCategories', 'featuredProducts', 'bestSellers', 'homeSubfeatures', 'homeSections', 'serviceSubtitle');
    }

    private function activeProjectsForHome()
    {
        if (! config('features.project', false)) {
            return collect();
        }

        return app(\App\Models\Project\Project::class)
            ->whereIsActive(1)
            ->limit(3)
            ->orderBy('sort_order')
            ->latest('id')
            ->get()
            ->map(function ($project) {
                $media = $project->getMedia('images');

                return [
                    ...$project->toArray(),
                    'thumbnail' => $media->first()?->getUrl('thumb'),
                    'image' => $media->first()?->getUrl('medium'),
                ];
            });
    }

    /**
     * Build hero section highlight data.
     * Customize badge and highlights here per project.
     *
     * @return array{badge: string, highlights: array<int, array{icon: string, label: string}>}
     */
    private function buildHeroData(): array
    {
        return [
            'badge' => 'Welcome to Our Platform',
            'highlights' => [
                ['icon' => SvgIcons::STAR, 'label' => 'Expert Team'],
                ['icon' => SvgIcons::SHIELD, 'label' => 'Certified Quality'],
                ['icon' => SvgIcons::CLOCK, 'label' => 'Fast Service'],
                ['icon' => SvgIcons::HEART, 'label' => 'Customer First'],
            ],
        ];
    }

    /**
     * Build stats section data.
     *
     * @return array<int, array{value: string, label: string, icon: string}>
     */
    private function buildStatsData(): array
    {
        return array_map(fn (array $stat): array => [
            'value' => $stat['value'],
            'label' => $stat['label'],
            'icon' => defined(SvgIcons::class.'::'.($stat['icon'] ?? '')) ? constant(SvgIcons::class.'::'.$stat['icon']) : '',
        ], (array) config('app.cab_home_stats', []));
    }

    /**
     * Build "Why Choose Us" cards data.
     *
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function buildWhyUsCards(): array
    {
        return [
            ['icon' => SvgIcons::SHIELD, 'title' => 'Certified Specialists', 'description' => 'Registered professionals with years of experience.'],
            ['icon' => SvgIcons::AWARD, 'title' => 'Modern Equipment', 'description' => 'State-of-the-art technology for accurate assessments.'],
            ['icon' => SvgIcons::HEART, 'title' => 'Client-First Approach', 'description' => 'Personalized plans tailored to your unique needs.'],
            ['icon' => SvgIcons::STAR, 'title' => 'Affordable Care', 'description' => 'Quality services accessible to all — transparent pricing.'],
        ];
    }

    /**
     * Build feature highlight cards for the features section.
     *
     * @return array<int, array{emoji: string, title: string, description: string}>
     */
    private function buildFeatureCards(): array
    {
        return [
            ['icon' => SvgIcons::CHECK_CIRCLE, 'title' => 'Expert Assessment', 'description' => 'Precise evaluation using standardised protocols'],
            ['icon' => SvgIcons::HEART, 'title' => 'Client-Centred Care', 'description' => 'Personalised plans for your needs'],
            ['icon' => SvgIcons::USERS, 'title' => 'All Age Groups', 'description' => 'Children, adults & senior citizens'],
            ['icon' => SvgIcons::ZAPPER, 'title' => 'Rehabilitation', 'description' => 'Evidence-based long-term improvement'],
        ];
    }

    /**
     * Build appointment service options for the contact/appointment form.
     *
     * @return array<int, string>
     */
    private function buildAppointmentServices(mixed $services): array
    {
        if ($services instanceof \Illuminate\Support\Collection && $services->isNotEmpty()) {
            return $services->pluck('title')->toArray();
        }

        return config('app.home_appointment_services', ['General Enquiry']);
    }

    /**
     * Build marquee items for the scrolling banner.
     *
     * @return array<int, array{id: int, text: string, url: string|null, target: string}>
     */
    private function buildMarqueeData(): array
    {
        if (! config('subfeatures_webpages.marquee.user', true)) {
            return [];
        }

        return Marquee::where('is_active', 1)
            ->orderBy('sort_order')
            ->get(['id', 'text', 'url', 'target'])
            ->toArray();
    }

    /**
     * Build hero slider data from the database.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildHeroSliders(): array
    {
        if (! config('subfeatures_webpages.hero_slider.user', true)) {
            return [];
        }

        return HeroSlider::where('is_active', 1)
            ->with('media')
            ->orderBy('sort_order')
            ->get()
            ->map(function ($slide) {
                $hasBackground = $slide->getMedia('background_image')->isNotEmpty();
                $converted = $hasBackground && is_array($slide->background_image_converted)
                    ? $slide->background_image_converted
                    : [];

                return [
                    'id' => $slide->id,
                    'badge_text' => $slide->badge_text,
                    'heading' => $slide->heading,
                    'description' => $slide->description,
                    'background_image' => $hasBackground ? $slide->background_image : null,
                    'background_image_converted' => $converted,
                    'background_image_srcset' => HeroLcpImage::srcset($converted),
                    'background_image_sizes' => '100vw',
                    'foreground_image' => $slide->getMedia('foreground_image')->isNotEmpty() ? $slide->foreground_image : null,
                    'heading_color' => $slide->heading_color,
                    'description_color' => $slide->description_color,
                    'badge_color' => $slide->badge_color,
                    'badge_bg_color' => $slide->badge_bg_color,
                    'button1_text' => $slide->button1_text,
                    'button1_url' => $slide->button1_url,
                    'button1_style' => $slide->button1_style,
                    'button1_target' => $slide->button1_target,
                    'button2_text' => $slide->button2_text,
                    'button2_url' => $slide->button2_url,
                    'button2_style' => $slide->button2_style,
                    'button2_target' => $slide->button2_target,
                    'text_position_x' => $slide->text_position_x,
                    'text_position_y' => $slide->text_position_y,
                    'text_width' => $slide->text_width,
                    'text_offset_x' => $slide->text_offset_x,
                    'text_offset_y' => $slide->text_offset_y,
                    'text_alignment' => $slide->text_alignment,
                    'buttons_position' => $slide->buttons_position,
                    'buttons_offset_x' => $slide->buttons_offset_x,
                    'buttons_offset_y' => $slide->buttons_offset_y,
                    'foreground_position_x' => $slide->foreground_position_x,
                    'foreground_position_y' => $slide->foreground_position_y,
                    'foreground_width' => $slide->foreground_width,
                    'foreground_offset_x' => $slide->foreground_offset_x,
                    'foreground_offset_y' => $slide->foreground_offset_y,
                    'overlay_color' => $slide->overlay_color,
                    'overlay_opacity' => $slide->overlay_opacity,
                    'features_json' => $slide->features_json,
                ];
            })
            ->toArray();
    }

    /**
     * @param  array<int, array<string, mixed>>  $heroSliders
     * @return array<int, array{href: string, media?: string}>
     */
    private function buildHeroLcpPreloads(array $heroSliders, mixed $data): array
    {
        $first = $heroSliders[0] ?? null;

        if (is_array($first) && ! empty($first['background_image'])) {
            $converted = is_array($first['background_image_converted'] ?? null)
                ? $first['background_image_converted']
                : [];

            return HeroLcpImage::preloads(
                HeroLcpImage::mobilePreload($converted, $first['background_image']),
                HeroLcpImage::desktopPreload($converted, $first['background_image']),
            );
        }

        $banner = is_object($data) ? ($data->banner_image ?? null) : null;
        if (is_string($banner) && $banner !== '') {
            $converted = is_object($data) && is_array($data->banner_image_converted ?? null)
                ? $data->banner_image_converted
                : [];

            return HeroLcpImage::preloads(
                HeroLcpImage::mobilePreload($converted, $banner),
                HeroLcpImage::desktopPreload($converted, $banner),
            );
        }

        return [];
    }

    private function buildHeroFallbackSrcset(mixed $data): ?string
    {
        if (! is_object($data) || ! is_array($data->banner_image_converted ?? null)) {
            return null;
        }

        return HeroLcpImage::srcset($data->banner_image_converted);
    }
}
