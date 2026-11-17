<x-layout.partner.guest
    title="Reset password"
    description="Please enter your new password below"
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Reset password - {{ config('app.name') }}</title>
    </x-slot>

    @include('components.auth.partials.reset-password-form', [
        'action' => route('partner.password.store'),
        'token' => $token,
        'email' => $email,
        'submitName' => 'Reset password',
    ])
</x-layout.partner.guest>
