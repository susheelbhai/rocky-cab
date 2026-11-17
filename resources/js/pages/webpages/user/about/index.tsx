import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import StorySection from './story';
import ValuesSection from './values';
import FounderSection from './founder';
import CtaSection from './cta';
import { type AboutPageProps } from './types';

export default function AboutPage() {
    const { data, hero, aboutSections } = usePage().props as unknown as AboutPageProps;
    const sections = aboutSections ?? {};

    return (
        <AppLayout title="About Us">
            <div className="bg-background text-foreground">
                {sections.hero && <HeroSection data={data} hero={hero} />}
                {sections.story && <StorySection data={data} />}
                {sections.values && <ValuesSection data={data} hero={hero} />}
                {sections.founder && <FounderSection data={data} hero={hero} />}
                {sections.cta && <CtaSection hero={hero} />}
            </div>
        </AppLayout>
    );
}
