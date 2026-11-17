export interface AboutPageData {
    banner: string;
    para1: string;
    para2: string;
    objective: string;
    mission: string;
    vision: string;
    founder_image: string;
    founder_message: string;
}

export interface AboutHeroData {
    tagline: string;
    title: string;
    title_highlight: string;
    subtitle: string;
    cta_title: string;
    cta_subtitle: string;
    founder_name: string;
    founder_designation: string;
}

export interface AboutPageProps {
    data: AboutPageData;
    hero: AboutHeroData;
    aboutSections: Record<string, string>;
}
