import { Head } from '@inertiajs/react';
import { TwoFactorSettingsPanel, type TwoFactorActionUrls } from '@/components/two-factor';
import AppLayout from '@/layouts/admin/app-layout';
import SettingsLayout from '@/themes/admin_default/settings/layout';
import { sidebarNavItems } from './data';

export default function TwoFactor({
    twoFactorEnabled,
    requiresConfirmation,
    urls,
}: {
    twoFactorEnabled: boolean;
    requiresConfirmation: boolean;
    urls: TwoFactorActionUrls;
}) {
    return (
        <AppLayout>
            <Head title="Two-factor authentication" />
            <SettingsLayout sidebarNavItems={sidebarNavItems}>
                <TwoFactorSettingsPanel
                    twoFactorEnabled={twoFactorEnabled}
                    requiresConfirmation={requiresConfirmation}
                    urls={urls}
                />
            </SettingsLayout>
        </AppLayout>
    );
}
