// Blog Hero v2 — Centered text with border
import HeroBannerCentered from '@/components/hero/HeroBannerCentered';
import { usePage } from '@inertiajs/react';
import { type BlogIndexPageProps } from '../types';

export default function HeroV2() {
    const { subtitle } = usePage().props as unknown as BlogIndexPageProps;
    return <HeroBannerCentered subtitle={subtitle} />;
}
