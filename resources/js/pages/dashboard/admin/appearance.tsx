import { Head } from "@inertiajs/react";

import AppearanceTabs from "@/components/ui/display/appearance-tabs";
import HeadingSmall from "@/components/ui/typography/heading-small";
import AppLayout from "@/layouts/admin/app-layout";

import SettingsLayout from "../../../themes/admin_default/settings/layout";
import { sidebarNavItems } from "./data";

export default function Appearance() {
    return (
        <AppLayout>
            <Head title="Appearance settings" />

            <SettingsLayout sidebarNavItems={sidebarNavItems}>
                <div className="space-y-6">
                    <HeadingSmall
                        title="Appearance settings"
                        description="Update your account's appearance settings"
                    />
                    <AppearanceTabs />
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
