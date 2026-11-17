<x-layout.user.app>
    <x-slot name="head">
        <title>Checkout — {{ $data->title }} | {{ config('app.name') }}</title>
    </x-slot>

    @relativeInclude('checkout.'.config('versionSwitcher.pricing_checkout.layout', 'v1'))
</x-layout.user.app>
