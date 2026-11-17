<x-layout.user.guest
    title="Log in to your account"
    description="Enter your email and password below to log in"
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Log in - {{ config('app.name') }}</title>
    </x-slot>

    @include('components.auth.partials.login-page-body', [
        'submitUrl' => $submitUrl ?? route('login'),
        'otpSendUrl' => $otpSendUrl ?? '',
        'otpVerifyUrl' => $otpVerifyUrl ?? '',
        'otpEnabled' => $otpEnabled ?? false,
        'canResetPassword' => $canResetPassword ?? true,
        'forgotPasswordRoute' => $forgotPasswordRoute ?? 'password.request',
        'socialData' => $socialData ?? [],
        'passwordButtonLabel' => 'Sign In',
        'showRegisterLink' => true,
        'registerRoute' => 'register',
    ])
</x-layout.user.guest>
