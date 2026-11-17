<x-layout.user.app>
    <x-slot name="head">
        <title>Blogs | {{ config('app.name') }}</title>
    </x-slot>

    @relativeInclude('index._switcher')
</x-layout.user.app>
