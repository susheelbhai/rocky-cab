// Blog Hero v4 — Clinical split layout
import HeroBannerClinical from '@/components/hero/HeroBannerClinical';
import { usePage } from '@inertiajs/react';
import { type BlogIndexPageProps } from '../types';

export default function HeroV4() {
    const { subtitle } = usePage().props as unknown as BlogIndexPageProps;
    return <HeroBannerClinical subtitle={subtitle} />;
}
