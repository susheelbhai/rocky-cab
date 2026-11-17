import { Head, usePage } from '@inertiajs/react';

import ContinueWithSocial from '@/components/auth/ContinueWithSocial';
import ContinueWithText from '@/components/auth/ContinueWithText';
import { LoginCredentialsSection } from '@/components/auth/login-credentials-section';
import TextLink from '@/components/ui/button/text-link';
import AuthLayout from '@/layouts/user/auth-layout';

interface LoginProps {
    submitUrl?: string;
    otpSendUrl?: string;
    otpVerifyUrl?: string;
    otpEnabled?: boolean;
    canResetPassword: boolean;
    forgotPasswordRoute?: string;
}

export default function Login({
    submitUrl = '',
    otpSendUrl = '',
    otpVerifyUrl = '',
    otpEnabled = false,
    canResetPassword,
    forgotPasswordRoute = 'password.request',
}: LoginProps) {
    const page = usePage();
    const socialData = page.props.socialData as Array<Record<string, { href: string }>>;
    const flashError = (page.props as { flash?: { error?: string } }).flash?.error;

    return (
        <AuthLayout title="Log in to your account" description="Enter your email and password below to log in">
            <Head title="Log in" />
            {flashError && (
                <div className="mb-4 rounded-div border border-destructive/30 bg-destructive/10 p-3 text-center text-sm text-destructive">
                    {flashError}
                </div>
            )}
            {socialData.map((item: Record<string, { href: string }>, id: number) => {
                const key = Object.keys(item)[0] as 'google' | 'facebook' | 'x' | 'linkedin' | 'github' | 'gitlab' | 'bitbucket' | 'slack' | 'apple' | 'amazon';
                const data = item[key];
                return (
                    <ContinueWithSocial
                        key={id}
                        platform={key}
                        href={data.href}
                    />
                );
            })}
            {socialData.length > 0 && <ContinueWithText />}

            <LoginCredentialsSection
                submitUrl={submitUrl}
                otpSendUrl={otpSendUrl}
                otpVerifyUrl={otpVerifyUrl}
                otpEnabled={otpEnabled}
                canResetPassword={canResetPassword}
                forgotPasswordRoute={forgotPasswordRoute}
                passwordButtonLabel="Sign In"
            />

            <div className="text-muted-foreground mt-4 text-center text-sm">
                Don't have an account?{' '}
                <TextLink href={route('register')} tabIndex={5}>
                    Sign up
                </TextLink>
            </div>
        </AuthLayout>
    );
}
