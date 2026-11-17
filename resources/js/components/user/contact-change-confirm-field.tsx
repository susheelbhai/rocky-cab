import { useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { useState, type FormEventHandler } from 'react';

import InputError from '@/components/form/input/input-error';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/form/input/input-otp';
import { Label } from '@/components/form/input/label';

interface ContactChangeConfirmFieldProps {
    field: 'email' | 'phone';
    newValue: string;
    confirmUrl: string;
    codeLength: number;
    /** Route to PATCH to discard the pending change. Omit to hide the button. */
    cancelUrl?: string;
    /** Route to PATCH to re-send the OTP. Omit to hide the button. */
    resendUrl?: string;
}

/**
 * A single pending-contact confirmation row: shows the new value and an OTP
 * input, PATCHing the code to the confirm route. On success the new value is
 * persisted by the backend. Also offers Cancel (discard the pending value so a
 * mistyped address can be corrected) and Resend (re-send the code).
 */
export default function ContactChangeConfirmField({
    field,
    newValue,
    confirmUrl,
    codeLength,
    cancelUrl,
    resendUrl,
}: ContactChangeConfirmFieldProps) {
    const [done, setDone] = useState(false);

    const form = useForm<{ field: string; code: string }>({
        field,
        code: '',
    });

    const cancelForm = useForm<{ field: string }>({ field });
    const resendForm = useForm<{ field: string }>({ field });
    const [resent, setResent] = useState(false);

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        form.transform((data) => ({ ...data, field }));
        form.patch(confirmUrl, {
            preserveScroll: true,
            onSuccess: () => setDone(true),
            onError: () => form.setData('code', ''),
        });
    };

    const cancel = () => {
        if (!cancelUrl) {
            return;
        }
        cancelForm.transform((data) => ({ ...data, field }));
        cancelForm.patch(cancelUrl, { preserveScroll: true });
    };

    const resend = () => {
        if (!resendUrl) {
            return;
        }
        setResent(false);
        resendForm.clearErrors();
        resendForm.transform((data) => ({ ...data, field }));
        resendForm.patch(resendUrl, {
            preserveScroll: true,
            onSuccess: () => {
                form.setData('code', '');
                setResent(true);
            },
        });
    };

    const label = field === 'email' ? 'email address' : 'phone number';
    const resendError = (resendForm.errors as Record<string, string>).resend;

    if (done) {
        return (
            <div className="rounded-div border border-success/40 bg-success/10 p-3 text-sm font-medium text-success">
                Your new {label} ({newValue}) has been confirmed.
            </div>
        );
    }

    return (
        <form onSubmit={submit} className="rounded-div border border-border bg-card p-4">
            <p className="text-sm text-muted-foreground">
                Enter the code sent to your new {label}:{' '}
                <span className="font-medium text-foreground">{newValue}</span>
            </p>

            <div className="mt-3 grid gap-2">
                <Label htmlFor={`contact-otp-${field}`}>Verification code</Label>
                <InputOTP
                    id={`contact-otp-${field}`}
                    maxLength={codeLength}
                    value={form.data.code}
                    onChange={(value) => form.setData('code', value)}
                >
                    <InputOTPGroup>
                        {Array.from({ length: codeLength }).map((_, index) => (
                            <InputOTPSlot key={index} index={index} />
                        ))}
                    </InputOTPGroup>
                </InputOTP>
                <InputError message={form.errors.code} />
                <InputError message={cancelForm.errors.field} />
            </div>

            <div className="mt-4 flex flex-wrap items-center gap-3">
                <button
                    type="submit"
                    disabled={form.processing || form.data.code.length < codeLength}
                    className="flex cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-sm text-primary-foreground disabled:cursor-not-allowed disabled:opacity-60"
                >
                    {form.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                    Confirm {label}
                </button>

                {resendUrl && (
                    <button
                        type="button"
                        onClick={resend}
                        disabled={resendForm.processing}
                        className="flex cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-card px-4 py-2 text-sm text-foreground transition-colors hover:bg-muted disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {resendForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                        Resend code
                    </button>
                )}

                {cancelUrl && (
                    <button
                        type="button"
                        onClick={cancel}
                        disabled={cancelForm.processing}
                        className="flex cursor-pointer items-center justify-center gap-2 rounded-button px-4 py-2 text-sm text-destructive transition-colors hover:underline disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {cancelForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                        Cancel / use a different {label}
                    </button>
                )}
            </div>

            {resendError && (
                <p className="mt-2 text-sm text-destructive">{resendError}</p>
            )}

            {resent && !resendError && (
                <p className="mt-2 text-sm font-medium text-success">
                    A new code was sent to {newValue}.
                </p>
            )}
        </form>
    );
}
