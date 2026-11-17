import { Head, usePage } from '@inertiajs/react';
import { TwoFactorSettingsPanel, type TwoFactorActionUrls } from '@/components/two-factor';
import { Container } from '@/components/ui/layout/container';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { type SharedData } from '@/types';

export default function TwoFactor({
    twoFactorEnabled,
    requiresConfirmation,
    urls,
}: {
    twoFactorEnabled: boolean;
    requiresConfirmation: boolean;
    urls: TwoFactorActionUrls;
}) {
    const enabled = Boolean(usePage<SharedData>().props.subfeatures?.auth?.two_factor?.user);

    return (
        <AppLayout>
            <div className="min-h-screen bg-gradient-to-br from-background via-background to-muted/20 py-8 sm:py-12">
                <Container className="max-w-3xl">
                    <Head title="Two-factor authentication" />
                    {enabled ? (
                        <TwoFactorSettingsPanel
                            twoFactorEnabled={twoFactorEnabled}
                            requiresConfirmation={requiresConfirmation}
                            urls={urls}
                        />
                    ) : null}
                </Container>
            </div>
        </AppLayout>
    );
}
