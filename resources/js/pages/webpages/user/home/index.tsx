import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import CabBookingSection from '@/pages/cab/user/home/booking';
import CabCtaSection from '@/pages/cab/user/home/cta';
import CabFleetSection from '@/pages/cab/user/home/fleet';
import CabHowItWorksSection from '@/pages/cab/user/home/how_it_works';
import CabPopularRoutesSection from '@/pages/cab/user/home/popular_routes';
import CabTrustSection from '@/pages/cab/user/home/trust';
import AboutSection from './about';
import AppointmentSection from './appointment';
import ClientSection from './clients';
import FeatureSection from './features';
import HeroSection from './hero';
import MarqueeSection from './marquee';
import NewsletterSection from './newsletter';
import ProjectSection from './projects';
import ServicesSection from './services';
import StatsSection from './stats';
import TeamSection from './team';
import TestimonialSection from './testimonials';
import WhyChooseUsSection from './why_us';
import type { HomePageProps } from './types';

const Page = () => {
    const pageData = usePage<HomePageProps>().props;
    const subfeatures = pageData.homeSubfeatures ?? { newsletter: true };
    const sections = pageData.homeSections ?? {};
    const cab = pageData.cab ?? {};

    return (
        <AppLayout title="Home"
            canonicalUrl={route('home')}>
            {sections.hero && <HeroSection data={{ appData: pageData.appData, data: pageData.data, heroData: pageData.heroData, heroSliders: pageData.heroSliders, heroFallbackSrcset: pageData.heroFallbackSrcset }} />}
            {cab.booking && <CabBookingSection data={cab.booking} />}
            {sections.stats && <StatsSection data={pageData.statsData} />}
            {sections.services && <ServicesSection data={pageData.services} subtitle={pageData.serviceSubtitle} />}
            {cab.how_it_works && <CabHowItWorksSection data={cab.how_it_works} />}
            {cab.popular_routes && <CabPopularRoutesSection data={cab.popular_routes} />}
            {cab.fleet && <CabFleetSection data={cab.fleet} />}
            {cab.trust && <CabTrustSection data={cab.trust} />}
            {sections.testimonials && <TestimonialSection data={pageData.testimonials} />}
            {sections.about && <AboutSection data={pageData.data} />}
            {sections.marquee && <MarqueeSection data={pageData.marqueeData} speed={pageData.marqueeSpeed} />}
            {sections.features && <FeatureSection data={pageData.data} featureCards={pageData.featureCards} />}
            {sections.projects && <ProjectSection data={pageData.projects} />}
            {sections.team && <TeamSection data={pageData.team} />}
            {sections.newsletter && subfeatures.newsletter && <NewsletterSection />}
            {sections.why_us && <WhyChooseUsSection data={pageData.whyUsCards} />}
            {sections.appointment && <AppointmentSection services={pageData.appointmentServices} />}
            {sections.clients && <ClientSection data={pageData.clients} />}
            {cab.cta && <CabCtaSection data={cab.cta} />}
        </AppLayout>
    );
};

export default Page;
