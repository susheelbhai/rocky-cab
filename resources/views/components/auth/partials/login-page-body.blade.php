@php
    $socialData = $socialData ?? [];
    $passwordButtonLabel = $passwordButtonLabel ?? 'Log in';
    $showRegisterLink = $showRegisterLink ?? false;
    $registerRoute = $registerRoute ?? 'register';
@endphp

@include('components.auth.partials.continue-with-social', ['providers' => $socialData])

@if (count($socialData) > 0)
    @include('components.auth.partials.continue-with-text')
@endif

@include('components.auth.partials.login-credentials-section', [
    'submitUrl' => $submitUrl ?? '',
    'otpSendUrl' => $otpSendUrl ?? '',
    'otpVerifyUrl' => $otpVerifyUrl ?? '',
    'otpEnabled' => $otpEnabled ?? false,
    'canResetPassword' => $canResetPassword ?? true,
    'forgotPasswordRoute' => $forgotPasswordRoute ?? 'password.request',
    'passwordButtonLabel' => $passwordButtonLabel,
])

@if ($showRegisterLink)
    <div class="mt-4 text-center text-sm text-muted-foreground">
        Don't have an account?
        <a
            href="{{ route($registerRoute) }}"
            class="cursor-pointer decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current dark:decoration-neutral-500"
            tabindex="5"
        >Sign up</a>
    </div>
@endif
