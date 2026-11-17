import Button from '@/components/ui/button/button';

type ResetTwoFactorButtonProps = {
    role: string;
    id: number;
    enabled?: boolean;
};

export default function ResetTwoFactorButton({
    role,
    id,
    enabled = false,
}: ResetTwoFactorButtonProps) {
    if (!id) {
        return null;
    }

    if (!enabled) {
        return <span className="text-sm text-muted-foreground">Off</span>;
    }

    return (
        <Button
            method="post"
            href={route('admin.two-factor.reset', { role, id })}
            text="Reset two-factor authentication"
            style="warning"
            confirmTitle="Reset two-factor authentication?"
            confirmText="They will be able to sign in with only their password, then set up 2FA again."
            confirmButtonText="Yes, reset"
        />
    );
}
