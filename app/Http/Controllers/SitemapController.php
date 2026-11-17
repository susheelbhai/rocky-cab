<?php

namespace App\Http\Controllers;

use App\Models\Blog\Blog;
use App\Models\Product\Product;
use App\Models\Service\Service;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function __invoke(): Sitemap
    {
        $sitemap = Sitemap::create();

        $namedRoutes = [
            'home',
            'about',
            'contact',
            'privacy',
            'tnc',
            'refund',
            'faq',
        ];

        if (Route::has('blog.index')) {
            $namedRoutes[] = 'blog.index';
        }

        if (Route::has('services')) {
            $namedRoutes[] = 'services';
        }

        if (Route::has('product.index')) {
            $namedRoutes[] = 'product.index';
        }

        foreach ($namedRoutes as $routeName) {
            $sitemap->add(Url::create(route($routeName)));
        }

        if (config('features.cab', false)) {
            foreach (['cab.routes.index', 'cab.fleet.index', 'cab.fares'] as $cabRouteName) {
                if (Route::has($cabRouteName)) {
                    $sitemap->add(Url::create(route($cabRouteName)));
                }
            }

            foreach (app('App\\Services\\Cab\\CabSitemapUrls')->urls() as $cabUrl) {
                $sitemap->add($cabUrl instanceof Url ? $cabUrl : Url::create((string) $cabUrl));
            }
        }

        if (class_exists(Blog::class) && Route::has('blog.show')) {
            foreach (
                Blog::query()
                    ->whereIsActive(1)
                    ->select(['id', 'slug', 'updated_at'])
                    ->cursor() as $blog
            ) {
                $sitemap->add(
                    Url::create(route('blog.show', $blog->slug))
                        ->setLastModificationDate($blog->updated_at)
                );
            }
        }

        if (class_exists(Product::class) && Route::has('product.show')) {
            foreach (
                Product::query()
                    ->whereIsActive(1)
                    ->select(['id', 'slug', 'updated_at'])
                    ->cursor() as $product
            ) {
                $sitemap->add(
                    Url::create(route('product.show', $product->slug))
                        ->setLastModificationDate($product->updated_at)
                );
            }
        }

        if (class_exists(Service::class) && Route::has('serviceDetail')) {
            foreach (
                Service::query()
                    ->whereIsActive(1)
                    ->select(['id', 'slug', 'updated_at'])
                    ->cursor() as $service
            ) {
                $sitemap->add(
                    Url::create(route('serviceDetail', $service->slug))
                        ->setLastModificationDate($service->updated_at)
                );
            }
        }

        return $sitemap;
    }
}
