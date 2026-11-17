<x-layout.partner.guest
    title="Forgot password"
    description="Enter your email to receive a password reset link"
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Forgot password - {{ config('app.name') }}</title>
    </x-slot>

    @include('components.auth.partials.forgot-password-form', [
        'action' => route('partner.password.email'),
        'loginRoute' => 'partner.login',
        'status' => $status ?? session('status'),
    ])
</x-layout.partner.guest>
