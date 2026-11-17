@props([
    'submitUrl' => '',
    'otpSendUrl' => '',
    'otpVerifyUrl' => '',
    'otpEnabled' => false,
    'canResetPassword' => true,
    'forgotPasswordRoute' => 'password.request',
    'identifierLabel' => 'Email or Phone',
    'identifierPlaceholder' => 'email@example.com or phone number',
    'identifierInputType' => 'text',
    'passwordButtonLabel' => 'Log in',
])

@php
    $inputClass = 'flex h-9 w-full min-w-0 rounded-input border border-input bg-input-bg px-3 py-1 text-base text-input-text shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground focus-visible:border-secondary focus-visible:ring-[3px] focus-visible:ring-secondary/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';
    $otpIdentifier = old('identifier', session('otp_login_identifier', ''));
    $loginValue = old('login', $otpIdentifier);
    $showOtp = $errors->has('code')
        || $errors->has('identifier')
        || session()->has('otp_login_identifier');
@endphp

<div
    x-data="{
        method: @js($showOtp ? 'otp' : 'password'),
        login: @js($loginValue),
        switchToPassword() {
            const otpInput = document.getElementById('otp-identifier');
            if (otpInput && otpInput.value) {
                this.login = otpInput.value;
            }
            this.method = 'password';
        },
        switchToOtp() {
            this.method = 'otp';
            this.$nextTick(() => {
                const otpInput = document.getElementById('otp-identifier');
                if (! otpInput) {
                    return;
                }
                otpInput.value = this.login;
                otpInput.dispatchEvent(new Event('input', { bubbles: true }));
            });
        },
    }"
>
    {{-- Login method toggle --}}
    @if ($otpEnabled)
        @include('components.auth.partials.login-method-toggle')
    @endif

    {{-- Password login form --}}
    <div x-show="method === 'password'" x-cloak>
        @include('components.auth.partials.password-login-form', [
            'submitUrl' => $submitUrl,
            'canResetPassword' => $canResetPassword,
            'forgotPasswordRoute' => $forgotPasswordRoute,
            'identifierLabel' => $identifierLabel,
            'identifierPlaceholder' => $identifierPlaceholder,
            'identifierInputType' => $identifierInputType,
            'inputClass' => $inputClass,
            'buttonLabel' => $passwordButtonLabel,
        ])
    </div>

    {{-- OTP login form --}}
    @if ($otpEnabled)
        <div x-show="method === 'otp'" x-cloak>
            @include('components.auth.partials.otp-login-form', [
                'otpSendUrl' => $otpSendUrl,
                'otpVerifyUrl' => $otpVerifyUrl,
                'identifierLabel' => $identifierLabel,
                'identifierPlaceholder' => $identifierPlaceholder,
                'identifierInputType' => $identifierInputType,
                'inputClass' => $inputClass,
                'otpIdentifier' => $otpIdentifier,
                'otpStep' => ($errors->has('code') || session()->has('otp_login_identifier')) ? 'verify' : 'send',
            ])
        </div>
    @endif
</div>
