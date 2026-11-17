// Blog Hero v1 — Banner image with overlay
import HeroBanner from '@/components/hero/HeroBanner';
import { usePage } from '@inertiajs/react';
import { type BlogIndexPageProps } from '../types';

export default function HeroV1() {
    const { bannerImage } = usePage().props as unknown as BlogIndexPageProps;
    return <HeroBanner bannerImage={bannerImage} />;
}
