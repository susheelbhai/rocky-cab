import { usePage } from '@inertiajs/react';
import { Container } from '@/components/ui/layout/container';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import InfoFormSection from './info_form';
import MapSection from './map';
import { type ContactPageProps } from './types';

export default function ContactPage() {
    const { appData, data: contactData, contactSections } = usePage().props as unknown as ContactPageProps;
    const sections = contactSections ?? {};

    return (
        <AppLayout title="Contact Us">
            <div className="min-h-screen bg-background text-foreground">
                <Container className="py-12 lg:py-16">
                    {sections.hero && <HeroSection />}
                    {sections.info_form && <InfoFormSection appData={appData} contactData={contactData} />}
                    {sections.map && <MapSection contactData={contactData} />}
                </Container>
            </div>
        </AppLayout>
    );
}
