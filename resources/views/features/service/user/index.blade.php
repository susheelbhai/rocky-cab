<x-layout.user.app>
    <x-slot name="head">
        <title>Services | {{ config('app.name') }}</title>
    </x-slot>

    @relativeInclude('index._switcher')
</x-layout.user.app>
