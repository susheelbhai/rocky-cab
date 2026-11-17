import type { SharedData } from '@/types';

export interface ServiceData {
    id?: number;
    title: string;
    desc?: string;
    short_description?: string;
    display_img?: string;
    display_img_converted?: { small: string; thumb?: string };
    slug?: string;
}

export interface TeamMember {
    id: number;
    name: string;
    designation: string;
    image?: string;
    image_converted?: { small: string };
}

export interface TestimonialData {
    id: number;
    name: string;
    organisation: string;
    designation: string;
    message: string;
    image: string;
}

export interface ClientLogo {
    id: number;
    name: string;
    url: string;
    logo: string;
}

export interface AboutData {
    about_image_converted: { medium: string };
    about_image?: string;
    about_heading: string;
    about_description: string;
}

export interface FeatureData {
    why_us_heading: string;
    why_us_description: string;
    why_us_image?: string;
    why_us_image_converted?: { medium: string };
}

export interface ProjectData {
    image: string;
    title: string;
    category: string;
}

export interface HeroHighlights {
    badge: string;
    highlights: Array<{ icon: string; label: string }>;
}

export interface StatData {
    value: string;
    label: string;
    icon: string;
}

export interface WhyUsCard {
    icon: string;
    title: string;
    description: string;
}

export interface FeatureCard {
    icon: string;
    title: string;
    description: string;
}

export interface MarqueeItem {
    id: number;
    text: string;
    url: string | null;
    target: string;
}

export interface HeroSlide {
    id: number;
    badge_text: string | null;
    heading: string;
    description: string | null;
    background_image: string | null;
    background_image_converted?: {
        small?: string;
        medium?: string;
        medium_large?: string;
        large?: string;
        xlarge?: string;
    };
    background_image_srcset?: string | null;
    background_image_sizes?: string;
    foreground_image: string | null;
    heading_color: string;
    description_color: string;
    badge_color: string;
    badge_bg_color: string;
    button1_text: string | null;
    button1_url: string | null;
    button1_style: string;
    button1_target: string;
    button2_text: string | null;
    button2_url: string | null;
    button2_style: string;
    button2_target: string;
    text_position_x: string;
    text_position_y: string;
    text_width: string;
    text_offset_x: string | null;
    text_offset_y: string | null;
    text_alignment: string;
    buttons_position: string;
    buttons_offset_x: string | null;
    buttons_offset_y: string | null;
    foreground_position_x: string;
    foreground_position_y: string;
    foreground_width: string;
    foreground_offset_x: string | null;
    foreground_offset_y: string | null;
    overlay_color: string | null;
    overlay_opacity: number;
    features_json: Array<{ icon: string; label: string }> | null;
}

export interface HomePageProps extends SharedData {
    appData: {
        name: string;
        whatsapp: string;
    };
    data: {
        banner_image: string;
        banner_heading: string;
        banner_description: string;
    } & AboutData & FeatureData;
    services: ServiceData[];
    projects: ProjectData[];
    team: TeamMember[];
    testimonials: TestimonialData[];
    clients: ClientLogo[];
    heroData?: HeroHighlights;
    statsData: StatData[];
    whyUsCards: WhyUsCard[];
    featureCards: FeatureCard[];
    appointmentServices: string[];
    marqueeData: MarqueeItem[];
    marqueeSpeed: number;
    homeSubfeatures?: {
        newsletter: boolean;
    };
    homeSections?: Record<string, string>;
    heroSliders?: HeroSlide[];
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    cab?: { booking?: any; how_it_works?: any; popular_routes?: any; fleet?: any; trust?: any; cta?: any };
    serviceSubtitle?: string;
    heroLcpPreloads?: Array<{ href: string; media?: string }>;
    heroFallbackSrcset?: string | null;
}
