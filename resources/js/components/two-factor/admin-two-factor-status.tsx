import { usePage } from '@inertiajs/react';
import { type SharedData } from '@/types';
import ResetTwoFactorButton from './reset-two-factor-button';

type AdminTwoFactorStatusProps = {
    role: string;
    id: number;
    enabled?: boolean;
    layout?: 'card' | 'row';
};

export default function AdminTwoFactorStatus({
    role,
    id,
    enabled = false,
    layout = 'card',
}: AdminTwoFactorStatusProps) {
    const available = Boolean(
        usePage<SharedData>().props.subfeatures?.auth?.two_factor?.[role],
    );

    if (!available || !id) {
        return null;
    }

    const control = (
        <ResetTwoFactorButton role={role} id={id} enabled={enabled} />
    );

    if (layout === 'row') {
        return (
            <tr className="border-y border-border">
                <td className="p-3">Two-factor authentication</td>
                <td className="p-3">{control}</td>
            </tr>
        );
    }

    return (
        <div className="rounded-div border border-border bg-card p-4">
            <span className="block text-xs font-semibold uppercase tracking-widest text-muted-foreground">
                Two-factor authentication
            </span>
            <div className="mt-2">{control}</div>
        </div>
    );
}
