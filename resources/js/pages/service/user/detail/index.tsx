import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import ContentSection from './content';
import SidebarSection from './sidebar';
import LayoutSection from './layout';
import { type ServiceDetailPageProps } from './types';

export default function ServiceDetail() {
    const { data: service, serviceDetailSections } = usePage().props as unknown as ServiceDetailPageProps;
    const sections = serviceDetailSections ?? {};

    return (
        <AppLayout title={service.title}>
            <div className="bg-background text-foreground">
                {sections.hero && <HeroSection service={service} />}
                {sections.layout && (
                    <LayoutSection
                        service={service}
                        ContentComponent={ContentSection}
                        SidebarComponent={SidebarSection}
                        showSidebar={!!sections.sidebar}
                    />
                )}
            </div>
        </AppLayout>
    );
}
