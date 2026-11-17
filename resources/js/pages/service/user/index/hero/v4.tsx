// Service Hero v4 — Clinical split layout
import HeroBannerClinical from '@/components/hero/HeroBannerClinical';
import { usePage } from '@inertiajs/react';
import { type ServiceIndexPageProps } from '../types';

export default function HeroV4() {
    const { subtitle } = usePage().props as unknown as ServiceIndexPageProps;
    return <HeroBannerClinical label="Our Services" title="Comprehensive Care for" titleHighlight="Communication" subtitle={subtitle ?? 'Tailored solutions designed around your needs.'} />;
}
