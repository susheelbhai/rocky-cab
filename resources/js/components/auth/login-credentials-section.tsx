import { useForm } from '@inertiajs/react';
import { useState, type FormEventHandler, type ReactNode } from 'react';

import { LoginMethodToggle } from '@/components/auth/login-method-toggle';
import { OtpLoginForm } from '@/components/auth/otp-login-form';
import { PasswordLoginForm } from '@/components/auth/password-login-form';

import type { LoginCredentialsSectionProps, LoginMethod } from './types';

interface LoginCredentialsSectionExtendedProps extends LoginCredentialsSectionProps {
    extraPasswordContent?: ReactNode;
    passwordButtonLabel?: string;
    passwordShowButton?: boolean;
}

export function LoginCredentialsSection({
    submitUrl,
    otpSendUrl,
    otpVerifyUrl,
    otpEnabled,
    canResetPassword,
    forgotPasswordRoute,
    identifierLabel,
    identifierPlaceholder,
    identifierInputType = 'text',
    identifierAutoComplete,
    extraPasswordContent,
    passwordButtonLabel,
    passwordShowButton,
}: LoginCredentialsSectionExtendedProps) {
    const otpAvailable = otpEnabled;
    const [method, setMethod] = useState<LoginMethod>('password');

    const { data, setData, post, processing, errors } = useForm({
        login: '',
        password: '',
        remember: false,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        if (submitUrl) {
            post(submitUrl);
        }
    };

    return (
        <>
            <LoginMethodToggle
                method={method}
                onChange={setMethod}
                otpAvailable={otpAvailable}
            />

            {method === 'password' ? (
                <>
                    <PasswordLoginForm
                        submitUrl={submitUrl}
                        canResetPassword={canResetPassword}
                        forgotPasswordRoute={forgotPasswordRoute}
                        identifierLabel={identifierLabel}
                        identifierPlaceholder={identifierPlaceholder}
                        identifierInputType={identifierInputType}
                        identifierAutoComplete={identifierAutoComplete}
                        login={data.login}
                        password={data.password}
                        remember={data.remember}
                        processing={processing}
                        errors={errors}
                        onLoginChange={(value) => setData('login', value)}
                        onPasswordChange={(value) => setData('password', value)}
                        onRememberChange={(value) => setData('remember', value)}
                        onSubmit={submit}
                        buttonLabel={passwordButtonLabel}
                        showButton={passwordShowButton ?? true}
                    />
                    {extraPasswordContent}
                </>
            ) : (
                <OtpLoginForm
                    otpSendUrl={otpSendUrl}
                    otpVerifyUrl={otpVerifyUrl}
                    identifierLabel={identifierLabel}
                    identifierPlaceholder={identifierPlaceholder}
                    identifierInputType={identifierInputType}
                    identifierAutoComplete={identifierAutoComplete}
                    initialIdentifier={data.login}
                    onIdentifierChange={(value) => setData('login', value)}
                />
            )}
        </>
    );
}
