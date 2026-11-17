<x-layout.user.app>
    <x-slot name="head">
        <title>{{ $data['name'] }} | {{ config('app.name') }}</title>
    </x-slot>
    @relativeInclude('detail._switcher')
</x-layout.user.app>
