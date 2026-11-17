import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import CardComponent from './card';
import LayoutSection from './layout';
import { type ServiceIndexPageProps } from './types';

export default function ServiceIndex() {
    const { data, paginationType = 'infinite', serviceSections } = usePage().props as unknown as ServiceIndexPageProps;
    const sections = serviceSections ?? {};

    return (
        <AppLayout title="Services">
            <div className="min-h-screen bg-background text-foreground">
                {sections.hero && <HeroSection />}
                {sections.layout && <LayoutSection data={data} paginationType={paginationType} CardComponent={CardComponent} />}
            </div>
        </AppLayout>
    );
}
