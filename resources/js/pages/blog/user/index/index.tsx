import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import CardComponent from './card';
import LayoutSection from './layout';
import { type BlogIndexPageProps } from './types';

export default function BlogIndex() {
    const { data, paginationType = 'infinite', blogSections } = usePage().props as unknown as BlogIndexPageProps;
    const sections = blogSections ?? {};

    return (
        <AppLayout title="Blogs">
            <div className="min-h-screen bg-background text-foreground">
                {sections.hero && <HeroSection />}
                {sections.layout && <LayoutSection data={data} paginationType={paginationType} CardComponent={CardComponent} />}
            </div>
        </AppLayout>
    );
}
