<x-layout.admin.guest
    title="Confirm your password"
    description="This is a secure area of the application. Please confirm your password before continuing."
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Confirm password - {{ config('app.name') }}</title>
    </x-slot>

    @include('components.auth.partials.confirm-password-form', [
        'action' => route('admin.password.confirm'),
        'submitName' => 'Confirm',
    ])
</x-layout.admin.guest>
