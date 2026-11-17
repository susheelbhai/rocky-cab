<?php

namespace App\Http\Controllers\Service\User;

use App\Http\Controllers\Controller;
use App\Models\Service\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $data = Service::whereIsActive(1)->with('media')->orderBy('sort_order')->latest('id')->paginate(12)->withQueryString();

        $bannerImage = file_exists(public_path('images/services-banner.jpg'))
            ? asset('images/services-banner.jpg')
            : null;

        $subtitle = config('app.service_subtitle', 'Tailored solutions designed around your needs.');
        $paginationType = config('versionSwitcher.pagination.user.service', 'infinite');
        $serviceSections = config('versionSwitcher.service', []);

        $this->seo(
            title: 'Services',
            description: 'Explore our services and solutions.',
            canonical: route('services'),
        );

        return $this->paginateOrRender('service/user/index', compact('data', 'bannerImage', 'subtitle', 'paginationType', 'serviceSections'));
    }

    public function show(string $slug)
    {
        $data = Service::whereSlug($slug)->whereIsActive(1)->firstOrFail();
        $heroImage = $data->display_img_converted?->large ?? $data->display_img;
        $plainSummary = strip_tags($data->short_description ?? '');
        $description = str($plainSummary ?: "{$data->title} — full details, scope, and deliverables.")
            ->limit(158, '…')
            ->toString();

        $serviceDetailSections = config('versionSwitcher.service_detail', []);

        $this->seo(
            title: $data->title,
            description: $description,
            canonical: route('serviceDetail', $slug),
            image: $heroImage ?: '',
        );

        return $this->render('service/user/detail', compact('data', 'serviceDetailSections'));
    }
}
