<?php

namespace App\Http\Controllers;

use App\Models\Blog\Blog;
use App\Models\Product\Product;
use App\Models\Service\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

class LlmsController extends Controller
{
    /**
     * Serve an llms.txt file (markdown-flavored) at the site root so LLMs and
     * AI search engines can discover the key pages and understand the entity.
     * Content is built dynamically from config + real routes (no hardcoded copy).
     */
    public function __invoke(): Response
    {
        $appName = (string) config('app.name');
        $summary = is_string(config('app.short_description'))
            ? trim((string) config('app.short_description'))
            : '';

        $lines = [];
        $lines[] = '# '.$appName;
        $lines[] = '';
        if ($summary !== '') {
            $lines[] = '> '.$summary;
            $lines[] = '';
        }

        $lines[] = '## Pages';
        $lines[] = '';
        foreach ($this->mainPages() as $label => $routeName) {
            if (Route::has($routeName)) {
                $lines[] = '- ['.$label.']('.route($routeName).')';
            }
        }

        foreach ([
            $this->contentLinks('Blog', Blog::class, 'blog.show'),
            $this->contentLinks('Services', Service::class, 'serviceDetail'),
            $this->contentLinks('Products', Product::class, 'product.show'),
        ] as $section) {
            if ($section !== []) {
                $lines[] = '';
                $lines = array_merge($lines, $section);
            }
        }

        $body = implode("\n", $lines)."\n";

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    /**
     * Main public page routes to advertise, keyed by human label.
     *
     * @return array<string, string>
     */
    private function mainPages(): array
    {
        return [
            'Home' => 'home',
            'About' => 'about',
            'Services' => 'services',
            'Products' => 'product.index',
            'Blog' => 'blog.index',
            'Pricing' => 'pricing',
            'FAQ' => 'faq',
            'Contact' => 'contact',
            'Privacy Policy' => 'privacy',
            'Terms & Conditions' => 'tnc',
            'Refund Policy' => 'refund',
        ];
    }

    /**
     * Build a markdown link section for a content model, guarded by feature/route availability.
     *
     * @param  class-string  $modelClass
     * @return array<int, string>
     */
    private function contentLinks(string $heading, string $modelClass, string $routeName): array
    {
        if (! class_exists($modelClass) || ! Route::has($routeName)) {
            return [];
        }

        $links = [];
        foreach (
            $modelClass::query()
                ->whereIsActive(1)
                ->select(['id', 'title', 'slug'])
                ->latest('id')
                ->limit(50)
                ->cursor() as $item
        ) {
            $links[] = '- ['.$item->title.']('.route($routeName, $item->slug).')';
        }

        if ($links === []) {
            return [];
        }

        return array_merge(['## '.$heading, ''], $links);
    }
}
