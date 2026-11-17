import { useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { useEffect, useState, type FormEventHandler } from 'react';

import { FormContainer } from '@/components/form/container/form-container';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/form/input/input-otp';
import InputError from '@/components/form/input/input-error';
import { Checkbox } from '@/components/form/input/checkbox';
import { Input } from '@/components/form/input/input';
import { Label } from '@/components/form/input/label';

const RESEND_COOLDOWN_SECONDS = 60;

interface OtpLoginFormProps {
    otpSendUrl: string;
    otpVerifyUrl: string;
    identifierLabel?: string;
    identifierPlaceholder?: string;
    identifierInputType?: 'email' | 'text';
    identifierAutoComplete?: string;
    initialIdentifier?: string;
    onIdentifierChange?: (value: string) => void;
}

export function OtpLoginForm({
    otpSendUrl,
    otpVerifyUrl,
    identifierLabel = 'Email address',
    identifierPlaceholder = 'email@example.com',
    identifierInputType = 'email',
    identifierAutoComplete = 'email',
    initialIdentifier = '',
    onIdentifierChange,
}: OtpLoginFormProps) {
    const [step, setStep] = useState<'send' | 'verify'>('send');
    const [resendSeconds, setResendSeconds] = useState(0);

    const sendForm = useForm({
        identifier: initialIdentifier,
    });

    useEffect(() => {
        sendForm.setData('identifier', initialIdentifier);
    }, [initialIdentifier]);

    const verifyForm = useForm({
        identifier: '',
        code: '',
        remember: false,
    });

    useEffect(() => {
        if (resendSeconds <= 0) {
            return;
        }

        const timer = window.setInterval(() => {
            setResendSeconds((current) => Math.max(current - 1, 0));
        }, 1000);

        return () => window.clearInterval(timer);
    }, [resendSeconds]);

    const sendOtp: FormEventHandler = (e) => {
        e.preventDefault();

        sendForm.post(otpSendUrl, {
            preserveScroll: true,
            onSuccess: () => {
                verifyForm.setData('identifier', sendForm.data.identifier);
                verifyForm.clearErrors();
                setStep('verify');
                setResendSeconds(RESEND_COOLDOWN_SECONDS);
            },
        });
    };

    const verifyOtp: FormEventHandler = (e) => {
        e.preventDefault();
        verifyForm.post(otpVerifyUrl, {
            preserveScroll: true,
            onError: () => {
                verifyForm.setData('code', '');
            },
        });
    };

    const resendOtp = () => {
        if (resendSeconds > 0 || sendForm.processing) {
            return;
        }

        sendForm.post(otpSendUrl, {
            preserveScroll: true,
            onSuccess: () => {
                setResendSeconds(RESEND_COOLDOWN_SECONDS);
            },
        });
    };

    if (step === 'send') {
        return (
            <FormContainer
                onSubmit={sendOtp}
                processing={sendForm.processing}
                showButton={false}
                className="space-y-6"
            >
                <div className="grid gap-6">
                    <div className="grid gap-2">
                        <Label htmlFor="otp-identifier">{identifierLabel}</Label>
                        <Input
                            id="otp-identifier"
                            type={identifierInputType}
                            required
                            autoFocus
                            autoComplete={identifierAutoComplete}
                            value={sendForm.data.identifier}
                            onChange={(e) => {
                                sendForm.setData('identifier', e.target.value);
                                onIdentifierChange?.(e.target.value);
                            }}
                            placeholder={identifierPlaceholder}
                        />
                        <InputError message={sendForm.errors.identifier} />
                    </div>

                    <button
                        type="submit"
                        disabled={sendForm.processing}
                        className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-primary-foreground disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {sendForm.processing && (
                            <LoaderCircle className="h-4 w-4 animate-spin" />
                        )}
                        Send login code
                    </button>
                </div>
            </FormContainer>
        );
    }

    return (
        <FormContainer
            onSubmit={verifyOtp}
            processing={verifyForm.processing}
            showButton={false}
            className="space-y-6"
        >
            <div className="grid gap-6">
                <p className="text-center text-sm text-muted-foreground">
                    Enter the login code sent to{' '}
                    <span className="font-medium text-foreground">
                        {verifyForm.data.identifier}
                    </span>
                </p>

                <div className="grid gap-2">
                    <Label htmlFor="otp-code" className="text-center">
                        Login code
                    </Label>
                    <div className="flex justify-center">
                        <InputOTP
                            id="otp-code"
                            maxLength={6}
                            value={verifyForm.data.code}
                            onChange={(value) => verifyForm.setData('code', value)}
                        >
                            <InputOTPGroup>
                                <InputOTPSlot index={0} />
                                <InputOTPSlot index={1} />
                                <InputOTPSlot index={2} />
                                <InputOTPSlot index={3} />
                                <InputOTPSlot index={4} />
                                <InputOTPSlot index={5} />
                            </InputOTPGroup>
                        </InputOTP>
                    </div>
                    <InputError message={verifyForm.errors.code} className="text-center" />
                    <InputError message={verifyForm.errors.identifier} className="text-center" />
                </div>

                <div className="flex items-center space-x-3">
                    <Checkbox
                        id="otp-remember"
                        name="remember"
                        checked={verifyForm.data.remember}
                        onClick={() =>
                            verifyForm.setData('remember', !verifyForm.data.remember)
                        }
                    />
                    <Label htmlFor="otp-remember">Remember me</Label>
                </div>

                <button
                    type="submit"
                    disabled={verifyForm.processing || verifyForm.data.code.length < 6}
                    className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-primary-foreground disabled:cursor-not-allowed disabled:opacity-60"
                >
                    {verifyForm.processing && (
                        <LoaderCircle className="h-4 w-4 animate-spin" />
                    )}
                    Verify and log in
                </button>

                <div className="flex items-center justify-between text-sm">
                    <button
                        type="button"
                        onClick={() => {
                            setStep('send');
                            verifyForm.reset();
                        }}
                        className="cursor-pointer text-primary hover:underline"
                    >
                        Change email or phone
                    </button>

                    <button
                        type="button"
                        onClick={resendOtp}
                        disabled={resendSeconds > 0 || sendForm.processing}
                        className="cursor-pointer text-primary hover:underline disabled:cursor-not-allowed disabled:text-muted-foreground disabled:no-underline"
                    >
                        {resendSeconds > 0
                            ? `Resend in ${resendSeconds}s`
                            : 'Resend code'}
                    </button>
                </div>
            </div>
        </FormContainer>
    );
}
