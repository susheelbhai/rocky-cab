import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import CardComponent from './index/card';
import { type FleetIndexPageProps } from './index/components/types';
import HeroSection from './index/hero';
import LayoutSection from './index/layout';

export default function FleetIndex() {
    const { data, filters, categories, paginationType = 'classic', sections } = usePage().props as unknown as FleetIndexPageProps;
    const enabled = sections ?? {};

    return (
        <AppLayout title="Our Fleet">
            <div className="min-h-screen bg-background text-foreground">
                {enabled.hero && <HeroSection />}
                {enabled.layout && (
                    <LayoutSection data={data} filters={filters} categories={categories} paginationType={paginationType} CardComponent={CardComponent} />
                )}
            </div>
        </AppLayout>
    );
}
