{{-- Switch layout: x-layout.user.app = normal header | x-layout.user.app-hero = transparent header over banner --}}
<x-layout.user.app>

    <x-slot name="head">
        <title>{{ config('app.name') }}</title>
        @if (! empty($structuredData))
            <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif
        @foreach(($heroLcpPreloads ?? []) as $heroLcpPreload)
            @if(is_array($heroLcpPreload) && !empty($heroLcpPreload['href']))
                <link
                    rel="preload"
                    as="image"
                    href="{{ $heroLcpPreload['href'] }}"
                    @if(!empty($heroLcpPreload['media'])) media="{{ $heroLcpPreload['media'] }}" @endif
                    fetchpriority="high"
                >
            @endif
        @endforeach
    </x-slot>

    @relativeInclude('hero.index')
    @if (! empty($cab['booking']))
        @includeIf('features.cab.user.home.booking.index', ['data' => $cab['booking']])
    @endif
    @relativeInclude('stats.index')
    @if(class_exists(\App\Models\Service\Service::class))
    @relativeInclude('services.index')
    @endif
    @if (! empty($cab['how_it_works']))
        @includeIf('features.cab.user.home.how_it_works.index', ['data' => $cab['how_it_works']])
    @endif
    @if (! empty($cab['popular_routes']))
        @includeIf('features.cab.user.home.popular_routes.index', ['data' => $cab['popular_routes']])
    @endif
    @if (! empty($cab['fleet']))
        @includeIf('features.cab.user.home.fleet.index', ['data' => $cab['fleet']])
    @endif
    @if (! empty($cab['trust']))
        @includeIf('features.cab.user.home.trust.index', ['data' => $cab['trust']])
    @endif
    @relativeInclude('testimonials.index')
    @relativeInclude('about.index')
    @relativeInclude('marquee.index')
    @relativeInclude('features.index')
    @relativeInclude('team.index')
    @if(config('subfeatures_webpages.newsletter.user', true))
    @relativeInclude('newsletter.index')
    @endif
    @relativeInclude('why_us.index')
    @relativeInclude('contact.index')
    @relativeInclude('clients.index')
    @if (! empty($cab['cta']))
        @includeIf('features.cab.user.home.cta.index', ['data' => $cab['cta']])
    @endif
</x-layout.user.app>