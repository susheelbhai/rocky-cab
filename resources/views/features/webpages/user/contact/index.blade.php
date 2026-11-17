<x-layout.user.app>
    <x-slot name="head">
        <title>Contact Us | {{ config('app.name') }}</title>
        @if (! empty($structuredData))
            <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endif
    </x-slot>

    <div class="min-h-screen bg-background text-foreground">
        <x-container class="px-4 py-12 lg:py-16">
            @relativeInclude('hero.index')
            @relativeInclude('info_form.index')
            @relativeInclude('map.index')
        </x-container>
    </div>
</x-layout.user.app>
