<x-layout.admin.guest
    title="Forgot password"
    description="Enter your email to receive a password reset link"
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Forgot password - {{ config('app.name') }}</title>
    </x-slot>

    @include('components.auth.partials.forgot-password-form', [
        'action' => route('admin.password.email'),
        'loginRoute' => 'admin.login',
        'status' => $status ?? session('status'),
    ])
</x-layout.admin.guest>
