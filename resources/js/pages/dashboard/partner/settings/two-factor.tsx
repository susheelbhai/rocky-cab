import { Head } from '@inertiajs/react';
import { TwoFactorSettingsPanel, type TwoFactorActionUrls } from '@/components/two-factor';
import AppLayout from '@/layouts/partner/app-layout';
import { type BreadcrumbItem } from '@/types';
import SettingsLayout from '@/themes/admin_default/settings/layout';
import { sidebarNavItems } from './data';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Two-factor authentication', href: '/partner/settings/two-factor' },
];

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
        <AppLayout breadcrumbs={breadcrumbs}>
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
