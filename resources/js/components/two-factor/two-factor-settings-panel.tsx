import { Form } from '@inertiajs/react';
import { ShieldCheck, ShieldOff } from 'lucide-react';
import { useState } from 'react';
import TwoFactorRecoveryCodes from '@/components/user/two-factor-recovery-codes';
import TwoFactorSetupModal from '@/components/user/two-factor-setup-modal';
import { Button } from '@/components/ui/button/button';
import HeadingSmall from '@/components/ui/typography/heading-small';
import { useTwoFactorAuth } from '@/hooks/use-two-factor-auth';

export type TwoFactorActionUrls = {
    enable: string;
    confirm: string;
    disable: string;
    qrCode: string;
    secretKey: string;
    recoveryCodes: string;
    regenerateRecoveryCodes: string;
};

type TwoFactorSettingsPanelProps = {
    twoFactorEnabled: boolean;
    requiresConfirmation: boolean;
    urls: TwoFactorActionUrls;
};

export default function TwoFactorSettingsPanel({
    twoFactorEnabled,
    requiresConfirmation,
    urls,
}: TwoFactorSettingsPanelProps) {
    const [showSetupModal, setShowSetupModal] = useState(false);
    const twoFactor = useTwoFactorAuth({
        qrCode: urls.qrCode,
        secretKey: urls.secretKey,
        recoveryCodes: urls.recoveryCodes,
    });

    return (
        <div className="space-y-6">
            <HeadingSmall
                title="Two-factor authentication"
                description="Add an extra layer of security to your account using an authenticator app"
            />

            {twoFactorEnabled ? (
                <div className="space-y-6">
                    <div className="flex items-start gap-3 rounded-div border border-border bg-card p-4">
                        <ShieldCheck className="mt-0.5 size-5 text-success" />
                        <div>
                            <span className="block font-medium text-foreground">
                                Two-factor authentication is enabled
                            </span>
                            <span className="block text-sm text-muted-foreground">
                                Your account requires a code from your authenticator app when you sign in.
                            </span>
                        </div>
                    </div>

                    <TwoFactorRecoveryCodes
                        recoveryCodesList={twoFactor.recoveryCodesList}
                        fetchRecoveryCodes={twoFactor.fetchRecoveryCodes}
                        errors={twoFactor.errors}
                        regenerateUrl={urls.regenerateRecoveryCodes}
                    />

                    <Form action={urls.disable} method="delete">
                        {({ processing }) => (
                            <Button
                                type="submit"
                                style="destructive"
                                disabled={processing}
                                className="cursor-pointer disabled:cursor-not-allowed"
                            >
                                <ShieldOff className="size-4" />
                                Disable two-factor authentication
                            </Button>
                        )}
                    </Form>
                </div>
            ) : (
                <div className="space-y-4">
                    <span className="block text-sm text-muted-foreground">
                        When two-factor authentication is enabled, you will be prompted for a secure, random pin during login, which you can retrieve from the TOTP-supported application on your phone.
                    </span>

                    <Form
                        action={urls.enable}
                        method="post"
                        onSuccess={() => setShowSetupModal(true)}
                    >
                        {({ processing }) => (
                            <Button
                                type="submit"
                                disabled={processing}
                                className="cursor-pointer disabled:cursor-not-allowed"
                            >
                                Enable two-factor authentication
                            </Button>
                        )}
                    </Form>
                </div>
            )}

            <TwoFactorSetupModal
                isOpen={showSetupModal}
                onClose={() => setShowSetupModal(false)}
                requiresConfirmation={requiresConfirmation}
                twoFactorEnabled={twoFactorEnabled}
                qrCodeSvg={twoFactor.qrCodeSvg}
                manualSetupKey={twoFactor.manualSetupKey}
                clearSetupData={twoFactor.clearSetupData}
                fetchSetupData={twoFactor.fetchSetupData}
                errors={twoFactor.errors}
                confirmUrl={urls.confirm}
            />
        </div>
    );
}
