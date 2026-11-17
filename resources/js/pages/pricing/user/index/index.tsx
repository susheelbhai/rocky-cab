import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import LayoutSection from './layout';
import { type PricingIndexPageProps } from './types';

export default function PricingIndex() {
    const props = usePage().props as unknown as PricingIndexPageProps;
    const sections = props.pricingSections ?? {};

    return (
        <AppLayout title="Pricing">
            <div className="min-h-screen bg-background text-foreground">
                {sections.hero && <HeroSection />}

                {sections.layout && <LayoutSection {...props} />}
            </div>
        </AppLayout>
    );
}
