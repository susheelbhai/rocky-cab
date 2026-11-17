<x-layout.user.app-sidebar>
    <x-slot name="head">
        <title>Edit Profile | {{ config('app.name') }}</title>
    </x-slot>

    @if(config('versionSwitcher.pages.profile'))
        @relativeInclude(config('versionSwitcher.pages.profile'))
    @endif
</x-layout.user.app-sidebar>
