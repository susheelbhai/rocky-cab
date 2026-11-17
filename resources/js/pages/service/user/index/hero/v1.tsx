// Service Hero v1 — Banner image with overlay
import HeroBanner from '@/components/hero/HeroBanner';
import { usePage } from '@inertiajs/react';
import { type ServiceIndexPageProps } from '../types';

export default function HeroV1() {
    const { bannerImage } = usePage().props as unknown as ServiceIndexPageProps;
    return <HeroBanner bannerImage={bannerImage} label="What We Offer" title="Our Services" />;
}
