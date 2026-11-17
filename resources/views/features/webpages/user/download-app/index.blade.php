<x-layout.user.app>
    <x-slot name="head">
        <title>Download App | {{ config('app.name') }}</title>
    </x-slot>

    @relativeInclude(config('versionSwitcher.pages.download_app', 'v1'))
</x-layout.user.app>
