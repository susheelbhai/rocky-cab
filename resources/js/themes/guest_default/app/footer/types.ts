import type { SharedData } from '@/types';

export interface FooterSocialLink {
    name: string;
    url: string;
    icon: string;
}

export interface FooterLinkGroup {
    title: string;
    items: { name: string; url: string }[];
}

export interface FooterData {
    links: FooterLinkGroup[];
    socialLinks: FooterSocialLink[];
    copyright: string;
    developed_by: string;
    developed_by_name: string;
    developed_by_url: string;
}

export interface AppData {
    name: string;
    tagline?: string;
    email?: string;
    phone: string;
    phone2?: string;
    address?: string;
    address_lines?: string[];
    postal_address?: {
        streetAddress?: string;
        addressLocality?: string;
        addressRegion?: string;
        postalCode?: string;
    };
    light_logo?: string;
}

export interface ImportantLink {
    id: string;
    name: string;
    href: string;
}

export interface FooterPageProps extends SharedData {
    appData: AppData;
    important_links: ImportantLink[];
    footerData: FooterData;
}
