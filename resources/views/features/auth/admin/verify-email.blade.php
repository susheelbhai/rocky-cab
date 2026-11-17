<x-layout.admin.guest
    title="Verify email"
    description="Please verify your email address by clicking on the link we just emailed to you."
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Email verification - {{ config('app.name') }}</title>
    </x-slot>

    @include('components.auth.partials.verify-email-body', [
        'sendUrl' => route('admin.verification.send'),
        'logoutUrl' => route('admin.logout'),
    ])
</x-layout.admin.guest>
