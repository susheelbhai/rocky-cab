import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import CardComponent from './index/card';
import HeroSection from './index/hero';
import LayoutSection from './index/layout';
import { type RoutesIndexPageProps } from './index/types';

export default function RoutesIndex() {
    const { data, filters, paginationType = 'load_more', sections = {}, emptyState } = usePage().props as unknown as RoutesIndexPageProps;

    return (
        <AppLayout title="Cab Routes">
            <div className="min-h-screen bg-background text-foreground">
                {sections.hero && <HeroSection />}
                {sections.layout && (
                    <LayoutSection data={data} filters={filters} paginationType={paginationType} emptyState={emptyState} CardComponent={CardComponent} />
                )}
            </div>
        </AppLayout>
    );
}
