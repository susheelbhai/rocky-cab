import { Form, Head } from '@inertiajs/react';
import { REGEXP_ONLY_DIGITS } from 'input-otp';
import { useRef, useState } from 'react';
import InputError from '@/components/form/input/input-error';
import { Button } from '@/components/ui/button/button';
import TextLink from '@/components/ui/button/text-link';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input/input-otp';
import { OTP_MAX_LENGTH } from '@/hooks/use-two-factor-auth';
import AuthLayout from '@/layouts/user/auth-layout';

type ChallengeProps = {
    submitUrl: string;
    loginUrl: string;
};

export default function TwoFactorChallenge({
    submitUrl,
    loginUrl,
}: ChallengeProps) {
    const [useRecoveryCode, setUseRecoveryCode] = useState(false);
    const [code, setCode] = useState('');
    const otpContainerRef = useRef<HTMLDivElement>(null);

    const clearCodeAndFocusFirst = () => {
        setCode('');
        requestAnimationFrame(() => {
            otpContainerRef.current?.querySelector('input')?.focus();
        });
    };

    return (
        <AuthLayout
            title="Two-factor authentication"
            description={
                useRecoveryCode
                    ? 'Enter one of your emergency recovery codes'
                    : 'Enter the 6-digit code from your authenticator app'
            }
        >
            <Head title="Two-factor challenge" />

            <Form
                action={submitUrl}
                method="post"
                resetOnError
                onError={clearCodeAndFocusFirst}
            >
                {({ processing, errors }) => (
                    <div className="space-y-4">
                        {useRecoveryCode ? (
                            <div className="grid gap-2">
                                <input
                                    name="recovery_code"
                                    type="text"
                                    autoComplete="one-time-code"
                                    className="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                    placeholder="Recovery code"
                                />
                                <InputError message={errors.recovery_code || errors.code} />
                            </div>
                        ) : (
                            <div
                                ref={otpContainerRef}
                                className="flex flex-col items-center space-y-3"
                            >
                                <InputOTP
                                    id="otp"
                                    name="code"
                                    maxLength={OTP_MAX_LENGTH}
                                    value={code}
                                    onChange={setCode}
                                    disabled={processing}
                                    pattern={REGEXP_ONLY_DIGITS}
                                >
                                    <InputOTPGroup>
                                        {Array.from(
                                            { length: OTP_MAX_LENGTH },
                                            (_, index) => (
                                                <InputOTPSlot
                                                    key={index}
                                                    index={index}
                                                />
                                            ),
                                        )}
                                    </InputOTPGroup>
                                </InputOTP>
                                <InputError message={errors.code} />
                            </div>
                        )}

                        <Button
                            type="submit"
                            className="w-full cursor-pointer disabled:cursor-not-allowed"
                            disabled={
                                processing ||
                                (!useRecoveryCode && code.length < OTP_MAX_LENGTH)
                            }
                        >
                            Continue
                        </Button>

                        <button
                            type="button"
                            className="w-full cursor-pointer text-sm text-muted-foreground underline"
                            onClick={() => setUseRecoveryCode((value) => !value)}
                        >
                            {useRecoveryCode
                                ? 'Use an authenticator code'
                                : 'Use a recovery code'}
                        </button>

                        <div className="text-center">
                            <TextLink href={loginUrl}>Back to login</TextLink>
                        </div>
                    </div>
                )}
            </Form>
        </AuthLayout>
    );
}
