import { ShieldCheck } from 'lucide-react';

import ContactChangeConfirmField from '@/components/user/contact-change-confirm-field';

type PendingContactChanges = {
    email?: string;
    phone?: string;
};

interface ContactChangeConfirmProps {
    /** Map of pending field => new value, e.g. { email: 'new@x.com' }. */
    pending: PendingContactChanges;
    /** Route to PATCH the confirmation to. */
    confirmUrl: string;
    /** Route to PATCH to discard a pending change. Omit to hide Cancel. */
    cancelUrl?: string;
    /** Route to PATCH to re-send the OTP. Omit to hide Resend. */
    resendUrl?: string;
    /** Length of the OTP code (defaults to 6). */
    codeLength?: number;
}

/**
 * Shown on profile screens when a user has requested an email or phone change.
 * The new value is not applied until the user enters the OTP that was sent to
 * that new value — this prevents a mistyped contact from locking the account.
 */
export default function ContactChangeConfirm({
    pending,
    confirmUrl,
    cancelUrl,
    resendUrl,
    codeLength = 6,
}: ContactChangeConfirmProps) {
    const fields = (Object.keys(pending) as Array<keyof PendingContactChanges>).filter(
        (field) => Boolean(pending[field]),
    );

    if (fields.length === 0) {
        return null;
    }

    return (
        <div className="mt-6 space-y-4 rounded-div border border-warning/40 bg-warning/10 p-5">
            <div className="flex items-start gap-3">
                <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-warning/20">
                    <ShieldCheck className="h-5 w-5 text-warning" />
                </div>
                <div>
                    <p className="text-sm font-semibold text-foreground">
                        Confirm your new contact details
                    </p>
                    <p className="mt-1 text-sm text-muted-foreground">
                        For your security, changes to your email or phone are not applied until
                        you enter the code we sent to the new value.
                    </p>
                </div>
            </div>

            {fields.map((field) => (
                <ContactChangeConfirmField
                    key={field}
                    field={field}
                    newValue={pending[field] as string}
                    confirmUrl={confirmUrl}
                    cancelUrl={cancelUrl}
                    resendUrl={resendUrl}
                    codeLength={codeLength}
                />
            ))}
        </div>
    );
}
